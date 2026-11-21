<?php

namespace App\Services;

use App\Mail\Mailer;
use App\Models\User;
use App\Models\UserNotification;
use App\Support\NotificationRoute;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Telegram\Bot\Laravel\Facades\Telegram;

class NotificationService
{
    /**
     * Record an in-app notification and optionally deliver it on other channels.
     *
     * Supported channels: in_app, email, whatsapp, telegram.
     */
    public function send(
        User $user,
        string $type,
        string $title,
        string $body = '',
        ?string $url = null,
        array $channels = ['in_app'],
        array $mailData = []
    ): ?UserNotification {
        $channels = array_values(array_unique($channels));
        $notification = null;

        if (in_array('in_app', $channels, true)) {
            try {
                $notification = UserNotification::create([
                    'user_id' => $user->id,
                    'type' => Str::limit($type, 80, ''),
                    'title' => Str::limit($title, 160, ''),
                    'body' => $body,
                    'url' => $url ? Str::limit($url, 2048, '') : null,
                ]);

                try {
                    app(PushNotificationService::class)->send(
                        $user,
                        Str::limit($title, 160, ''),
                        $body,
                        NotificationRoute::data($notification->id, $type, $url)
                    );
                } catch (\Throwable $exception) {
                    Log::warning('Unable to send push notification', [
                        'user_id' => $user->id,
                        'exception' => $exception::class,
                    ]);
                }
            } catch (\Throwable $exception) {
                Log::warning('Unable to store in-app notification', [
                    'user_id' => $user->id,
                    'type' => $type,
                    'exception' => $exception::class,
                ]);
            }
        }

        if (in_array('email', $channels, true) && $user->notify_email && ! empty($user->email)) {
            try {
                Mail::to($user->email)->send(new Mailer([
                    'name' => trim($user->fName.' '.$user->lName),
                    'title' => $title,
                    'body' => $body,
                    'url' => $url,
                ] + $mailData, 'template.notification', $title));
            } catch (\Throwable $exception) {
                Log::warning('Unable to send notification email', [
                    'user_id' => $user->id,
                    'type' => $type,
                    'exception' => $exception::class,
                ]);
            }
        }

        if (in_array('whatsapp', $channels, true) && $user->notify_whatsapp && ! empty($user->whatsappNumber)) {
            try {
                $message = trim($title."\n\n".$body.($url ? "\n\n".$url : ''));
                if (function_exists('sendWhatsAppMessage')) {
                    sendWhatsAppMessage($user->whatsappNumber, $message);
                }
            } catch (\Throwable $exception) {
                Log::warning('Unable to send notification WhatsApp message', [
                    'user_id' => $user->id,
                    'type' => $type,
                    'exception' => $exception::class,
                ]);
            }
        }

        if (in_array('telegram', $channels, true) && $user->notify_telegram && ! empty($user->telegram_id)) {
            try {
                Telegram::sendMessage([
                    'chat_id' => $user->telegram_id,
                    'text' => trim($title."\n\n".$body.($url ? "\n\n".$url : '')),
                ]);
            } catch (\Throwable $exception) {
                Log::warning('Unable to send notification Telegram message', [
                    'user_id' => $user->id,
                    'type' => $type,
                    'exception' => $exception::class,
                ]);
            }
        }

        return $notification;
    }
}
