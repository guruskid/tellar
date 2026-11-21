<?php

namespace App\Http\Controllers;

use App\Mail\Mailer;
use App\Models\EmailCampaign;
use App\Models\EmailMessage;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class EmailAdminController extends Controller
{
    public function index(Request $request)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $validated = $request->validate([
            'search' => 'nullable|string|max:254',
            'mailbox' => 'nullable|in:inbox,sent,all',
        ]);
        $search = trim($validated['search'] ?? '');
        $mailbox = $validated['mailbox'] ?? 'inbox';
        $inboxCount = EmailMessage::where('direction', 'inbound')->count();
        $sentCount = EmailMessage::where('direction', 'outbound')->count();
        $emails = EmailMessage::query()
            ->when($mailbox === 'inbox', fn ($query) => $query->where('direction', 'inbound'))
            ->when($mailbox === 'sent', fn ($query) => $query->where('direction', 'outbound'))
            ->when($search !== '', fn ($query) => $query->where(function ($matches) use ($search) {
                $matches->where('sender', 'like', '%'.$search.'%')
                    ->orWhere('recipient', 'like', '%'.$search.'%')
                    ->orWhere('subject', 'like', '%'.$search.'%');
            }))
            ->latest('received_at')
            ->latest('id')
            ->paginate(30)
            ->withQueryString();
        $templates = EmailTemplate::latest()->get();

        $lastSyncedAt = Cache::get('support_mailbox:last_synced');
        $lastSyncedAt = $lastSyncedAt ? \Carbon\Carbon::parse($lastSyncedAt) : null;
        $lastSyncResult = Cache::get('support_mailbox:last_result');
        $imapConfig = config('services.support_imap');
        $imapConfigured = filled($imapConfig['host'] ?? null)
            && filled($imapConfig['username'] ?? null)
            && filled($imapConfig['password'] ?? null);

        return view('account.admin-emails', compact(
            'emails',
            'templates',
            'search',
            'mailbox',
            'inboxCount',
            'sentCount',
            'lastSyncedAt',
            'lastSyncResult',
            'imapConfigured'
        ));
    }

    public function syncMailbox()
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $exitCode = Artisan::call('app:sync-support-mailbox');
        $output = trim(Artisan::output());

        if ($exitCode !== 0) {
            return back()->withErrors([
                'mailbox' => $output ?: 'Mailbox sync failed. Check the IMAP configuration and application logs.',
            ]);
        }

        return back()->with('status', $output ?: 'Support mailbox synced.');
    }

    public function show($id)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $email = EmailMessage::with('user')->findOrFail($id);
        $templates = EmailTemplate::where('active', true)->latest()->get();
        $mailbox = $email->direction === 'inbound' ? 'inbox' : 'sent';

        $replyValues = [
            'name' => $email->user ? trim($email->user->fName.' '.$email->user->lName) : (string) $email->sender,
            'email' => (string) $email->sender,
            'subject' => (string) $email->subject,
            'unsubscribe_url' => '',
        ];
        $replyTemplates = $templates->map(fn (EmailTemplate $template) => [
            'id' => $template->id,
            'name' => $template->name,
            'subject' => $this->renderContent($template->subject, $replyValues),
            'body' => $this->renderContent($template->body, $replyValues),
        ])->values();

        $replySubject = (string) $email->subject;
        if ($replySubject === '') {
            $replySubject = 'Re: your message';
        } elseif (! \Illuminate\Support\Str::startsWith(mb_strtolower($replySubject), 're:')) {
            $replySubject = 'Re: '.$replySubject;
        }

        return view('account.admin-email-show', compact(
            'email',
            'templates',
            'replyTemplates',
            'replyValues',
            'replySubject',
            'mailbox'
        ));
    }

    public function composePage()
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $templates = EmailTemplate::where('active', true)->latest()->get();

        return view('account.admin-email-compose', compact('templates'));
    }

    public function templatesPage()
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $templates = EmailTemplate::latest()->get();

        return view('account.admin-email-templates', compact('templates'));
    }

    public function storeTemplate(Request $request)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $data = $request->validate([
            'name' => 'required|string|max:120|unique:email_templates,name',
            'subject' => ['required', 'string', 'max:255', 'not_regex:/[\r\n]/'],
            'body' => 'required|string|max:10000',
        ]);
        $this->validatePlaceholders($data['subject']."\n".$data['body']);

        EmailTemplate::create($data + ['created_by' => Auth::id()]);

        return back()->with('status', 'Email template saved.');
    }

    public function updateTemplate(Request $request, $id)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $template = EmailTemplate::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:120|unique:email_templates,name,'.$template->id,
            'subject' => ['required', 'string', 'max:255', 'not_regex:/[\r\n]/'],
            'body' => 'required|string|max:10000',
            'active' => 'required|boolean',
        ]);
        $this->validatePlaceholders($data['subject']."\n".$data['body']);
        $template->update($data);

        return back()->with('status', 'Email template updated.');
    }

    public function reply(Request $request, $id)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $data = $request->validate([
            'template_id' => 'nullable|integer|exists:email_templates,id',
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:254',
            'subject' => ['nullable', 'string', 'max:255', 'not_regex:/[\r\n]/'],
            'body' => 'nullable|string|max:10000',
        ]);
        $message = EmailMessage::whereKey($id)->where('direction', 'inbound')->firstOrFail();
        abort_unless($message->sender && mb_strtolower($message->sender) === mb_strtolower($data['email']), 422);

        $values = [
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $message->subject ?? '',
            'unsubscribe_url' => '',
        ];

        $subject = trim((string) ($data['subject'] ?? ''));
        $body = trim((string) ($data['body'] ?? ''));

        // A template is a convenience, not a requirement. When one is chosen
        // it only fills the fields that the admin left blank.
        if (! empty($data['template_id'])) {
            $template = EmailTemplate::where('active', true)->find($data['template_id']);
            if (! $template) {
                throw ValidationException::withMessages([
                    'template_id' => 'The selected template is no longer available.',
                ]);
            }

            $rendered = $this->renderTemplate($template, $values);
            $subject = $subject !== '' ? $subject : $rendered['subject'];
            $body = $body !== '' ? $body : $rendered['body'];
        }

        if ($subject === '') {
            $subject = 'Re: '.($message->subject ?: 'your message');
        }

        if ($body === '') {
            return back()->withInput()->withErrors([
                'body' => 'Write a reply message or select a template to fill it in.',
            ]);
        }

        try {
            Mail::to($data['email'])->send(new Mailer([
                'name' => $data['name'],
                'subject' => $subject,
                'body' => $body,
            ], 'template.admin-email', $subject));
        } catch (\Throwable $exception) {
            Log::error('Admin email reply failed', ['message_id' => $message->id, 'exception' => $exception::class]);

            return back()->withInput()->withErrors(['email' => 'Email could not be sent. Check the mail transport configuration.']);
        }

        return back()->with('status', 'Reply sent.');
    }

    public function compose(Request $request)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $data = $request->validate([
            'email' => 'required|email|max:254',
            'name' => 'nullable|string|max:120',
            'template_id' => 'nullable|integer|exists:email_templates,id',
            'subject' => ['required', 'string', 'max:255', 'not_regex:/[\r\n]/'],
            'body' => 'required|string|max:10000',
        ]);
        if (! empty($data['template_id'])) {
            EmailTemplate::where('active', true)->findOrFail($data['template_id']);
        }
        $this->validatePlaceholders($data['subject']."\n".$data['body']);
        $values = [
            'name' => $data['name'] ?? '',
            'email' => $data['email'],
            'subject' => $data['subject'],
            'unsubscribe_url' => '',
        ];
        $subject = $this->renderContent($data['subject'], $values);
        $body = $this->renderContent($data['body'], $values);

        try {
            Mail::to($data['email'])->send(new Mailer([
                'name' => $data['name'] ?? '',
                'subject' => $subject,
                'body' => $body,
            ], 'template.admin-email', $subject));
        } catch (\Throwable $exception) {
            Log::error('Admin composed email failed', [
                'recipient' => $data['email'],
                'exception' => $exception::class,
            ]);

            return back()->withInput()->withErrors(['email' => 'Email could not be sent. Check the mail transport configuration.']);
        }

        return redirect()->route('admin.emails', ['mailbox' => 'sent'])->with('status', 'Email sent and added to the sent archive.');
    }

    private function validatePlaceholders(string $content): void
    {
        preg_match_all('/\{\{\s*([a-z_]+)\s*\}\}/', $content, $matches);
        $invalid = array_diff(array_unique($matches[1]), ['name', 'email', 'subject', 'unsubscribe_url']);
        if ($invalid) {
            throw ValidationException::withMessages([
                'body' => 'Unsupported placeholders: '.implode(', ', $invalid),
            ]);
        }
    }

    private function renderTemplate(EmailTemplate $template, array $values): array
    {
        return [
            'subject' => $this->renderContent($template->subject, $values),
            'body' => $this->renderContent($template->body, $values),
        ];
    }

    private function renderContent(string $content, array $values): string
    {
        return preg_replace_callback(
            '/\{\{\s*([a-z_]+)\s*\}\}/',
            fn ($match) => $values[$match[1]] ?? '',
            $content,
        );
    }
}
