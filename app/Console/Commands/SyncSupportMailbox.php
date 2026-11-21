<?php

namespace App\Console\Commands;

use App\Models\EmailMessage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Webklex\PHPIMAP\ClientManager;

class SyncSupportMailbox extends Command
{
    protected $signature = 'app:sync-support-mailbox
                            {--folder= : IMAP folder to sync (defaults to SUPPORT_IMAP_FOLDER)}
                            {--limit= : Maximum number of messages to scan}
                            {--test : Only verify the connection and folder access}';

    protected $description = 'Synchronize support mailbox messages into the admin email center';

    public function handle(): int
    {
        $config = config('services.support_imap');
        if (empty($config['host']) || empty($config['username']) || empty($config['password'])) {
            $this->error('Support mailbox IMAP credentials are not configured. Set SUPPORT_IMAP_* or MAIL_* values.');

            return self::FAILURE;
        }

        // Trim accidental whitespace from copied environment values.
        $config['host'] = trim((string) $config['host']);
        $config['username'] = trim((string) $config['username']);
        $config['password'] = (string) $config['password'];

        $folderName = (string) ($this->option('folder') ?: ($config['folder'] ?? 'INBOX'));
        $limit = max(1, (int) ($this->option('limit') ?: ($config['sync_limit'] ?? 500)));
        $markSeen = (bool) ($config['mark_seen'] ?? false);

        $manager = new ClientManager([
            'accounts' => ['support' => $config],
            'default' => 'support',
        ]);

        $client = null;
        try {
            $client = $manager->account('support');
            $client->connect();

            $folder = $client->getFolder($folderName);
            if ($folder === null) {
                $this->error("IMAP folder [{$folderName}] was not found.");

                return self::FAILURE;
            }

            if ($this->option('test')) {
                // Run a small search so authentication and folder access are both verified.
                $folder->messages()->all()->setFetchOrderDesc()->limit(1)->get();
                $this->info("Connected to {$config['host']} and opened [{$folderName}] as {$config['username']}.");

                return self::SUCCESS;
            }

            $direction = stripos($folderName, 'sent') !== false ? 'outbound' : 'inbound';

            // Fetch in small pages. Asking a mail server for hundreds of full
            // messages in one request can fail with an empty IMAP response.
            $query = $folder->messages()->all()->setFetchOrderDesc();
            $chunkSize = min(25, max(1, $limit));
            $page = 1;
            $scanned = 0;
            $imported = 0;

            while ($scanned < $limit) {
                $messages = $query->limit($chunkSize, $page)->get();
                if ($messages->isEmpty()) {
                    break;
                }

                foreach ($messages as $message) {
                    if ($scanned >= $limit) {
                        break;
                    }
                    $scanned++;

                    $uid = (string) $message->getUid();
                    if ($uid === '') {
                        continue;
                    }

                    $from = $message->getFrom()->first();
                    $to = $message->getTo()->first();
                    $messageId = $message->getMessageId();

                    $htmlBody = trim((string) $message->getHTMLBody());
                    $textBody = trim((string) $message->getTextBody());

                    $attributes = [
                        'direction' => $direction,
                        'folder' => $folderName,
                        'message_id' => is_object($messageId) && method_exists($messageId, 'first')
                            ? $messageId->first()
                            : $messageId,
                        'sender' => $from?->mail,
                        'recipient' => $to?->mail,
                        'subject' => $message->getSubject(),
                        'body' => $textBody !== '' ? $textBody : $this->htmlToText($htmlBody),
                        'body_html' => $htmlBody !== '' ? $htmlBody : null,
                        'received_at' => $message->getDate()?->toDate(),
                    ];

                    $emailMessage = EmailMessage::firstOrNew(['remote_id' => 'imap:'.$uid]);
                    $isNew = ! $emailMessage->exists;
                    $emailMessage->fill($attributes);

                    // Encrypted casts generate new ciphertext on every set, so
                    // compare the decrypted values before writing an update.
                    $changed = $isNew;
                    if (! $changed) {
                        foreach (array_keys($attributes) as $key) {
                            if ($emailMessage->getOriginal($key) != $emailMessage->getAttribute($key)) {
                                $changed = true;
                                break;
                            }
                        }
                    }

                    if ($changed) {
                        $emailMessage->save();
                    }

                    if ($isNew) {
                        $imported++;
                    }

                    if ($markSeen) {
                        $message->setFlag('Seen');
                    }
                }

                if ($messages->count() < $chunkSize) {
                    break;
                }

                $page++;
            }

            $syncedAt = now();
            Cache::forever('support_mailbox:last_synced', $syncedAt->toIso8601String());
            Cache::forever('support_mailbox:last_result', [
                'folder' => $folderName,
                'scanned' => $scanned,
                'imported' => $imported,
                'limit' => $limit,
                'synced_at' => $syncedAt->toIso8601String(),
            ]);

            $this->info("Synced [{$folderName}]: scanned {$scanned}, imported {$imported} new message(s).");

            return self::SUCCESS;
        } catch (\Throwable $exception) {
            Log::error('Support mailbox sync failed', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
                'folder' => $folderName,
            ]);
            $this->error('Support mailbox sync failed: '.$exception->getMessage());

            return self::FAILURE;
        } finally {
            if ($client?->isConnected()) {
                $client->disconnect();
            }
        }
    }

    /**
     * Turn an HTML email body into readable plain text without leaking the
     * contents of <style>, <script>, <head> or comments into the message.
     */
    private function htmlToText(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        $html = preg_replace('/<(head|style|script|title|noscript)\b[^>]*>.*?<\/\1>/is', ' ', $html) ?? $html;
        $html = preg_replace('/<!--.*?-->/s', ' ', $html) ?? $html;
        $html = preg_replace('/<(br|hr)\b[^>]*\/?>/i', "\n", $html) ?? $html;
        $html = preg_replace('/<\/(p|div|tr|li|h[1-6]|table|blockquote|section|article|ul|ol)\s*>/i', "\n\n", $html) ?? $html;
        $html = preg_replace('/<li\b[^>]*>/i', "\u{2022} ", $html) ?? $html;

        $text = strip_tags($html);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace("\u{00A0}", ' ', $text);
        $text = preg_replace('/[ \t]+/', ' ', $text) ?? $text;
        $text = preg_replace('/[ \t]*\n[ \t]*/', "\n", $text) ?? $text;
        $text = preg_replace('/\n{3,}/', "\n\n", $text) ?? $text;

        return trim($text);
    }
}
