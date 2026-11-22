<?php

namespace App\Services;

use App\Mail\Mailer;
use App\Models\BroadcastCampaign;
use App\Models\BroadcastContactList;
use App\Models\BroadcastRecipient;
use App\Models\BroadcastTemplate;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class BroadcastService
{
    public const CHANNELS = ['email', 'whatsapp', 'telegram', 'in_app'];

    public function channelConfig(string $channel): array
    {
        return config("tellar.broadcast.channels.{$channel}", []);
    }

    public function allChannels(): array
    {
        $out = [];
        foreach (self::CHANNELS as $channel) {
            $out[$channel] = $this->channelConfig($channel);
        }

        return $out;
    }

    public function audiences(): array
    {
        return [
            'all_contacts' => 'All active contacts with channel consent',
            'customers' => 'Customers with at least one successful transaction',
            'new_users' => 'New users from the last 30 days',
            'resellers' => 'Reseller accounts',
            'uploaded' => 'Uploaded contact list (CSV)',
        ];
    }

    public function normalizeDestination(string $channel, ?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        if ($channel === 'email') {
            return filter_var($value, FILTER_VALIDATE_EMAIL) ? $value : null;
        }

        if ($channel === 'telegram') {
            return ctype_digit($value) ? $value : null;
        }

        // WhatsApp
        $digits = preg_replace('/\D+/', '', $value);
        if (strlen($digits) < 7) {
            return null;
        }

        if (str_starts_with($digits, '0') && strlen($digits) === 11) {
            $digits = config('tellar.broadcast.country_code', '234').substr($digits, 1);
        }

        return $digits;
    }

    public function eligibleUsersQuery(string $channel, string $audience = 'all_contacts')
    {
        $query = User::query()
            ->whereNull('deleted_at')
            ->where('status', 'active');

        if ($channel === 'email') {
            $query->whereNotNull('email_verified_at')
                ->whereNull('marketing_unsubscribed_at')
                ->whereNotNull('email')
                ->where('notify_email', true);
        } elseif ($channel === 'whatsapp') {
            $query->whereNotNull('whatsappNumber')
                ->where('notify_whatsapp', true);
        } elseif ($channel === 'telegram') {
            $query->whereNotNull('telegram_id')
                ->where('notify_telegram', true);
        } elseif ($channel === 'in_app') {
            $query->where('notify_push', true);
        }

        if ($audience === 'customers') {
            $query->whereHas('transactions', fn ($q) => $q->whereIn('status', ['successful', 'delivered', 'pending']));
        } elseif ($audience === 'new_users') {
            $query->where('created_at', '>=', now()->subDays(30));
        } elseif ($audience === 'resellers') {
            $query->where('is_reseller', true);
        }

        return $query;
    }

    public function createCampaign(array $data, User $admin): BroadcastCampaign
    {
        $channel = $data['channel'];
        $template = null;

        if (! empty($data['template_id'])) {
            $template = BroadcastTemplate::where('channel', $channel)
                ->where('active', true)
                ->findOrFail($data['template_id']);
        }

        $subject = trim((string) ($data['subject'] ?? ($template->subject ?? '')));
        $body = trim((string) ($data['body'] ?? ($template->body ?? '')));

        if ($body === '') {
            throw new \InvalidArgumentException('A message body is required.');
        }

        $batchSize = (int) ($data['batch_size'] ?? $this->channelConfig($channel)['batch_size'] ?? 25);
        $batchSize = max(1, min(1000, $batchSize));

        $delayMin = (int) ($data['delay_min_ms'] ?? $this->channelConfig($channel)['delay_min_ms'] ?? 800);
        $delayMax = (int) ($data['delay_max_ms'] ?? $this->channelConfig($channel)['delay_max_ms'] ?? 2500);
        $dailyLimit = isset($data['daily_limit']) && $data['daily_limit'] !== ''
            ? (int) $data['daily_limit']
            : (int) ($this->channelConfig($channel)['daily_limit'] ?? 0);

        $scheduledAt = $data['scheduled_at'] ?? null;

        $isUpload = ($data['audience'] ?? '') === 'uploaded';
        $contactsFile = $data['contacts_file'] ?? null;
        $contactListId = $data['contact_list_id'] ?? null;

        if ($isUpload && $contactListId) {
            $list = BroadcastContactList::where('channel', $channel)->findOrFail($contactListId);
            $contactsFile = $list->file_path;
        }

        if ($isUpload && ! $contactsFile && ! $contactListId) {
            throw new \InvalidArgumentException('Upload a CSV contact list or select a saved list for this broadcast.');
        }

        if ($isUpload && $contactsFile && ! $contactListId) {
            $list = BroadcastContactList::create([
                'name' => $data['contact_list_name'] ?? ($data['name'].' list'),
                'channel' => $channel,
                'file_path' => $contactsFile,
                'total_recipients' => 0,
                'created_by' => $admin->id,
            ]);
            $contactListId = $list->id;
        }

        $status = $isUpload
            ? 'importing'
            : ($scheduledAt && now()->lt($scheduledAt) ? 'scheduled' : 'queued');

        $campaign = BroadcastCampaign::create([
            'name' => $data['name'],
            'channel' => $channel,
            'template_id' => $template?->id,
            'subject' => $subject !== '' ? $subject : null,
            'body' => $body,
            'audience' => $data['audience'] ?? 'all_contacts',
            'contacts_source' => $isUpload ? 'upload' : 'database',
            'contacts_file' => $contactsFile,
            'contact_list_id' => $contactListId,
            'status' => $status,
            'batch_size' => $batchSize,
            'delay_min_ms' => $delayMin,
            'delay_max_ms' => $delayMax,
            'daily_limit' => $dailyLimit > 0 ? $dailyLimit : null,
            'scheduled_at' => $scheduledAt,
            'created_by' => $admin->id,
        ]);

        if (! $isUpload) {
            $this->populateRecipients($campaign);
        }

        return $campaign;
    }

    public function populateRecipients(BroadcastCampaign $campaign): void
    {
        $query = $this->eligibleUsersQuery($campaign->channel, $campaign->audience);
        $seen = [];

        $query->select(['id', 'email', 'number', 'whatsappNumber', 'telegram_id', 'fName', 'lName'])
            ->chunkById(500, function ($users) use ($campaign, &$seen) {
                $rows = [];

                foreach ($users as $user) {
                    $destination = $this->destinationFor($campaign->channel, $user);
                    if (! $destination || isset($seen[$destination])) {
                        continue;
                    }

                    $seen[$destination] = true;
                    $rows[] = [
                        'campaign_id' => $campaign->id,
                        'user_id' => $user->id,
                        'channel' => $campaign->channel,
                        'destination' => $destination,
                        'status' => 'pending',
                        'attempts' => 0,
                        'next_attempt_at' => null,
                        'last_error' => null,
                        'sent_at' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                if ($rows) {
                    BroadcastRecipient::insertOrIgnore($rows);
                }
            });

        $campaign->update(['total_recipients' => BroadcastRecipient::where('campaign_id', $campaign->id)->count()]);
    }

    public function importCampaignRecipients(BroadcastCampaign $campaign): void
    {
        if ($campaign->contacts_source !== 'upload') {
            return;
        }

        if ($campaign->status !== 'importing') {
            return;
        }

        $filePath = $campaign->contacts_file;

        if (! $filePath && $campaign->contact_list_id) {
            $list = BroadcastContactList::find($campaign->contact_list_id);
            $filePath = $list?->file_path;
        }

        if (! $filePath) {
            $campaign->update(['status' => 'failed', 'last_error' => 'No contact file is attached to this broadcast.']);

            return;
        }

        $path = storage_path('app/'.ltrim($filePath, '/'));

        if (! is_file($path)) {
            $campaign->update(['status' => 'failed', 'last_error' => 'Uploaded contact file is missing.']);

            return;
        }

        $handle = fopen($path, 'r');
        if (! $handle) {
            $campaign->update(['status' => 'failed', 'last_error' => 'Unable to read the uploaded file.']);

            return;
        }

        $header = fgetcsv($handle);
        if (! is_array($header)) {
            fclose($handle);
            $campaign->update(['status' => 'failed', 'last_error' => 'The uploaded file is empty.']);

            return;
        }

        $header = array_map(fn ($value) => strtolower(trim((string) $value)), $header);
        $destinationColumn = $this->importDestinationColumn($campaign->channel, $header);
        $nameColumn = $this->importNameColumn($header);

        if ($destinationColumn === null) {
            fclose($handle);
            $campaign->update(['status' => 'failed', 'last_error' => 'No destination column found. Use email, phone/number, or telegram_id/chat_id.']);

            return;
        }

        $seen = [];
        $rows = [];
        $chunkSize = 1000;

        while (($data = fgetcsv($handle)) !== false) {
            if (count($data) < count($header)) {
                continue;
            }

            $destination = $this->normalizeDestination(
                $campaign->channel,
                $data[$destinationColumn] ?? null
            );

            if (! $destination || isset($seen[$destination])) {
                continue;
            }

            $seen[$destination] = true;
            $name = $nameColumn !== null ? trim((string) ($data[$nameColumn] ?? '')) : null;

            $rows[] = [
                'campaign_id' => $campaign->id,
                'user_id' => null,
                'channel' => $campaign->channel,
                'destination' => $destination,
                'name' => $name !== '' ? $name : null,
                'status' => 'pending',
                'attempts' => 0,
                'next_attempt_at' => null,
                'last_error' => null,
                'sent_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (count($rows) >= $chunkSize) {
                BroadcastRecipient::insertOrIgnore($rows);
                $rows = [];
            }
        }

        fclose($handle);

        if ($rows) {
            BroadcastRecipient::insertOrIgnore($rows);
        }

        $campaign->update([
            'total_recipients' => BroadcastRecipient::where('campaign_id', $campaign->id)->count(),
            'status' => $campaign->scheduled_at && now()->lt($campaign->scheduled_at) ? 'scheduled' : 'queued',
        ]);

        if ($campaign->contact_list_id) {
            BroadcastContactList::whereKey($campaign->contact_list_id)->update([
                'total_recipients' => BroadcastRecipient::where('campaign_id', $campaign->id)->count(),
            ]);
        }
    }

    private function importDestinationColumn(string $channel, array $header): ?int
    {
        $candidates = match ($channel) {
            'email' => ['email', 'mail', 'e-mail'],
            'whatsapp' => ['phone', 'number', 'whatsapp', 'mobile', 'msisdn'],
            'telegram' => ['telegram_id', 'chat_id', 'telegram', 'id'],
            default => [],
        };

        foreach ($candidates as $candidate) {
            $index = array_search($candidate, $header, true);
            if ($index !== false) {
                return $index;
            }
        }

        // Fall back to the first column.
        return $header ? 0 : null;
    }

    private function importNameColumn(array $header): ?int
    {
        foreach (['name', 'full_name', 'fullname', 'first_name'] as $candidate) {
            $index = array_search($candidate, $header, true);
            if ($index !== false) {
                return $index;
            }
        }

        return null;
    }

    private function destinationFor(string $channel, User $user): ?string
    {
        if ($channel === 'email') {
            return $this->normalizeDestination('email', $user->email);
        }

        if ($channel === 'whatsapp') {
            return $this->normalizeDestination('whatsapp', $user->whatsappNumber);
        }

        if ($channel === 'telegram') {
            return $this->normalizeDestination('telegram', $user->telegram_id);
        }

        if ($channel === 'in_app') {
            return (string) $user->id;
        }

        return null;
    }

    public function renderMessage(BroadcastCampaign $campaign, ?User $user = null, ?BroadcastRecipient $recipient = null): array
    {
        $name = 'there';
        $firstName = 'there';

        if ($user) {
            $name = trim($user->fName.' '.$user->lName);
            $firstName = trim($user->fName);
        } elseif ($recipient && $recipient->name) {
            $name = $recipient->name;
            $firstName = explode(' ', trim($recipient->name))[0];
        }

        $values = [
            'name' => $name,
            'first_name' => $firstName,
            'email' => $user?->email ?? '',
            'phone' => $user?->whatsappNumber ?? ($recipient?->destination ?? ''),
            'referral' => $user?->referral ?? '',
            'app_url' => config('app.url'),
            'preferences_url' => url('/account/profile'),
        ];

        if ($campaign->channel === 'email' && $user) {
            $values['unsubscribe_url'] = URL::temporarySignedRoute('email.unsubscribe', now()->addYears(5), ['id' => $user->id]);
        }

        $render = fn (string $content) => preg_replace_callback(
            '/\{\{\s*([a-z_]+)\s*\}\}/',
            fn ($match) => $values[$match[1]] ?? '',
            $content
        );

        $subject = $render($campaign->subject ?? '');
        $body = $render($campaign->body);

        if ($campaign->channel === 'email' && ! empty($values['unsubscribe_url'])) {
            $body .= "\n\n--\nUnsubscribe: ".$values['unsubscribe_url'];
        } elseif (in_array($campaign->channel, ['whatsapp', 'telegram'], true)) {
            $body .= "\n\nManage preferences: ".$values['preferences_url'];
        }

        return ['subject' => $subject, 'body' => $body];
    }

    public function sendOne(BroadcastCampaign $campaign, BroadcastRecipient $recipient): bool
    {
        $user = $recipient->user;
        $rendered = $this->renderMessage($campaign, $user, $recipient);
        $subject = $rendered['subject'];
        $body = $rendered['body'];

        if ($campaign->channel === 'email') {
            Mail::to($recipient->destination)->send(new Mailer([
                'name' => $user ? trim($user->fName.' '.$user->lName) : 'there',
                'subject' => $subject,
                'body' => $body,
            ], 'template.admin-email', $subject !== '' ? $subject : ($campaign->name ?: 'Tellar update')));

            return true;
        }

        if ($campaign->channel === 'whatsapp') {
            if (! function_exists('sendWhatsAppMessage')) {
                throw new \RuntimeException('WhatsApp helper is not available.');
            }

            $result = sendWhatsAppMessage($recipient->destination, $body);

            if (is_array($result) && isset($result['error'])) {
                throw new \RuntimeException('WhatsApp gateway did not accept the message: '.$result['error']);
            }

            return true;
        }

        if ($campaign->channel === 'telegram') {
            $token = config('services.telegram.bots.Tellarngbot.token');
            if (! $token) {
                throw new \RuntimeException('Telegram bot token is not configured.');
            }

            $response = Http::timeout(10)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $recipient->destination,
                'text' => $body,
                'disable_web_page_preview' => true,
            ]);

            if (! $response->successful() || ($response->json('ok') !== true)) {
                throw new \RuntimeException('Telegram API error: '.$response->body());
            }

            return true;
        }

        if ($campaign->channel === 'in_app') {
            if (! $user) {
                throw new \RuntimeException('This recipient has no Tellar account for an in-app notification.');
            }

            app(NotificationService::class)->send(
                $user,
                'broadcast',
                $subject !== '' ? $subject : ($campaign->name ?: 'Tellar update'),
                $body,
                url('/account/notifications'),
                ['in_app']
            );

            return true;
        }

        throw new \RuntimeException('Unsupported channel: '.$campaign->channel);
    }

    public function sendTest(string $channel, string $subject, string $body, User $admin): bool
    {
        $campaign = new BroadcastCampaign([
            'name' => 'Test broadcast',
            'channel' => $channel,
            'subject' => $subject,
            'body' => $body,
            'audience' => 'all_contacts',
            'status' => 'draft',
            'batch_size' => 1,
            'delay_min_ms' => 0,
            'delay_max_ms' => 0,
            'created_by' => $admin->id,
        ]);

        $destination = $this->destinationFor($channel, $admin);
        if (! $destination) {
            throw new \RuntimeException('Your account does not have a valid destination for '.$channel.'.');
        }

        $recipient = new BroadcastRecipient([
            'campaign_id' => 0,
            'user_id' => $admin->id,
            'channel' => $channel,
            'destination' => $destination,
            'status' => 'pending',
        ]);

        return $this->sendOne($campaign, $recipient);
    }

    public function inQuietHours(): bool
    {
        $config = config('tellar.broadcast.quiet_hours', []);
        if (! filter_var($config['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN)) {
            return false;
        }

        $hour = (int) now()->format('G');
        $start = (int) ($config['start'] ?? 21);
        $end = (int) ($config['end'] ?? 7);

        if ($start < $end) {
            return $hour >= $start && $hour < $end;
        }

        return $hour >= $start || $hour < $end;
    }
}
