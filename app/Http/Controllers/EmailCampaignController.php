<?php

namespace App\Http\Controllers;

use App\Models\EmailCampaign;
use App\Models\EmailCampaignRecipient;
use App\Models\EmailTemplate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmailCampaignController extends Controller
{
    public function index()
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $templates = EmailTemplate::where('active', true)->latest()->get();
        $campaigns = EmailCampaign::with('template')
            ->withCount('recipients')
            ->withCount(['recipients as sent_count' => fn ($query) => $query->where('status', 'sent')])
            ->withCount(['recipients as failed_count' => fn ($query) => $query->where('status', 'failed')])
            ->latest()
            ->limit(50)
            ->get();

        return view('account.admin-email-campaigns', compact('templates', 'campaigns'));
    }

    public function store(Request $request)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'not_regex:/[\r\n]/'],
            'template_id' => 'required|integer|exists:email_templates,id',
        ]);
        $template = EmailTemplate::where('active', true)->findOrFail($data['template_id']);

        preg_match_all('/\{\{\s*([a-z_]+)\s*\}\}/', $template->subject."\n".$template->body, $matches);
        $invalid = array_diff(array_unique($matches[1]), ['name', 'email', 'subject', 'unsubscribe_url']);
        if ($invalid) {
            return back()->withErrors(['template_id' => 'The selected template has unsupported placeholders.']);
        }

        $campaign = EmailCampaign::create([
            'name' => $data['name'],
            'template_id' => $template->id,
            'created_by' => Auth::id(),
            'status' => 'queued',
            'started_at' => now(),
        ]);

        User::query()->whereNotNull('email_verified_at')
            ->whereNull('marketing_unsubscribed_at')
            ->whereNotNull('email')
            ->select(['id', 'email'])
            ->chunkById(500, function ($users) use ($campaign) {
                foreach ($users as $user) {
                    EmailCampaignRecipient::firstOrCreate([
                        'campaign_id' => $campaign->id,
                        'email' => $user->email,
                    ], ['user_id' => $user->id]);
                }
            });

        return redirect()->route('admin.emails.campaigns')->with('status', 'Campaign queued for verified email addresses that have not unsubscribed. Delivery runs on the scheduler.');
    }
}
