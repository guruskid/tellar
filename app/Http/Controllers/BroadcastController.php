<?php

namespace App\Http\Controllers;

use App\Models\BroadcastCampaign;
use App\Models\BroadcastContactList;
use App\Models\BroadcastRecipient;
use App\Models\BroadcastTemplate;
use App\Services\BroadcastService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BroadcastController extends Controller
{
    public function __construct(private BroadcastService $service) {}

    public function index()
    {
        $this->adminOnly();

        $templates = BroadcastTemplate::latest()->get();
        $campaigns = BroadcastCampaign::with('template')
            ->withCount('recipients')
            ->latest()
            ->limit(50)
            ->get();

        $contactLists = BroadcastContactList::latest()->get();

        return view('account.admin-broadcasts', [
            'templates' => $templates,
            'campaigns' => $campaigns,
            'channels' => $this->service->allChannels(),
            'audiences' => $this->service->audiences(),
            'contactLists' => $contactLists,
        ]);
    }

    public function store(Request $request)
    {
        $this->adminOnly();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'not_regex:/[\r\n]/'],
            'channel' => ['required', 'in:email,whatsapp,telegram,in_app'],
            'template_id' => ['nullable', 'integer', 'exists:broadcast_templates,id'],
            'subject' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:20000'],
            'audience' => ['required', 'in:all_contacts,customers,new_users,resellers,uploaded'],
            'contacts_file' => ['nullable', 'file', 'mimes:csv,txt', 'max:51200', 'required_if:audience,uploaded'],
            'contact_list_id' => ['nullable', 'integer', 'exists:broadcast_contact_lists,id'],
            'contact_list_name' => ['nullable', 'string', 'max:120'],
            'scheduled_at' => ['nullable', 'date'],
            'batch_size' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'delay_min_ms' => ['nullable', 'integer', 'min:0', 'max:60000'],
            'delay_max_ms' => ['nullable', 'integer', 'min:0', 'max:60000'],
            'daily_limit' => ['nullable', 'integer', 'min:1', 'max:1000000'],
        ]);

        if (empty($data['body']) && empty($data['template_id'])) {
            return back()->withErrors(['body' => 'Write a message or choose a template.'])->withInput();
        }

        if ($data['channel'] === 'in_app' && $data['audience'] === 'uploaded') {
            return back()->withErrors(['contact_list_id' => 'In-app broadcasts need Tellar accounts; choose a database audience instead.'])->withInput();
        }

        if ($request->hasFile('contacts_file')) {
            $file = $request->file('contacts_file');
            $path = $file->storeAs('broadcasts', Str::uuid().'.'.$file->getClientOriginalExtension());
            $data['contacts_file'] = $path;
        }

        try {
            $campaign = $this->service->createCampaign($data, Auth::user());
        } catch (\Throwable $exception) {
            return back()->withErrors(['body' => $exception->getMessage()])->withInput();
        }

        $message = "Broadcast queued for {$campaign->total_recipients} recipient(s). Delivery runs on the scheduler in small batches to protect your accounts.";

        return redirect()->route('admin.broadcasts')->with('status', $message);
    }

    public function test(Request $request)
    {
        $this->adminOnly();

        $data = $request->validate([
            'channel' => ['required', 'in:email,whatsapp,telegram,in_app'],
            'subject' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:20000'],
        ]);

        try {
            $this->service->sendTest($data['channel'], $data['subject'] ?? '', $data['body'], Auth::user());
        } catch (\Throwable $exception) {
            return back()->withErrors(['test' => $exception->getMessage()])->withInput();
        }

        return back()->with('status', 'Test message sent to your own account.');
    }

    public function storeTemplate(Request $request)
    {
        $this->adminOnly();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'not_regex:/[\r\n]/'],
            'channel' => ['required', 'in:email,whatsapp,telegram,in_app'],
            'subject' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:20000'],
            'active' => ['nullable', 'boolean'],
        ]);

        BroadcastTemplate::create([
            'name' => $data['name'],
            'channel' => $data['channel'],
            'subject' => $data['subject'] ?? null,
            'body' => $data['body'],
            'active' => (bool) ($data['active'] ?? true),
            'created_by' => Auth::id(),
        ]);

        return back()->with('status', 'Template saved.');
    }

    public function updateTemplate(Request $request, $id)
    {
        $this->adminOnly();

        $template = BroadcastTemplate::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'not_regex:/[\r\n]/'],
            'subject' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:20000'],
            'active' => ['nullable', 'boolean'],
        ]);

        $template->update([
            'name' => $data['name'],
            'subject' => $data['subject'] ?? null,
            'body' => $data['body'],
            'active' => (bool) ($data['active'] ?? $template->active),
        ]);

        return back()->with('status', 'Template updated.');
    }

    public function pause($id)
    {
        $this->adminOnly();

        BroadcastCampaign::findOrFail($id)->update(['status' => 'paused']);

        return back()->with('status', 'Broadcast paused.');
    }

    public function resume($id)
    {
        $this->adminOnly();

        $campaign = BroadcastCampaign::findOrFail($id);
        $campaign->update(['status' => $campaign->scheduled_at && now()->lt($campaign->scheduled_at) ? 'scheduled' : 'queued']);

        return back()->with('status', 'Broadcast resumed.');
    }

    public function cancel($id)
    {
        $this->adminOnly();

        $campaign = BroadcastCampaign::findOrFail($id);
        $campaign->update(['status' => 'cancelled', 'completed_at' => now()]);
        BroadcastRecipient::where('campaign_id', $campaign->id)
            ->where('status', 'pending')
            ->update(['status' => 'skipped', 'last_error' => 'Cancelled by admin']);

        return back()->with('status', 'Broadcast cancelled.');
    }

    public function retryFailed($id)
    {
        $this->adminOnly();

        $campaign = BroadcastCampaign::findOrFail($id);
        BroadcastRecipient::where('campaign_id', $campaign->id)
            ->where('status', 'failed')
            ->update(['status' => 'pending', 'attempts' => 0, 'next_attempt_at' => null, 'last_error' => null]);
        $campaign->update(['status' => 'queued']);

        return back()->with('status', 'Failed recipients queued for retry.');
    }

    private function adminOnly(): void
    {
        abort_unless((int) Auth::user()->role === 2, 403);
    }
}
