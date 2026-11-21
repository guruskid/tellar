<?php

namespace App\Support;

use Illuminate\Support\Str;

class NotificationRoute
{
    public static function fromUrl(?string $url): string
    {
        $path = (string) parse_url((string) $url, PHP_URL_PATH);

        if ($path === '') {
            return 'notifications';
        }

        if (preg_match('#/account/transactions/(\d+)#', $path, $matches)) {
            return 'transaction/'.$matches[1];
        }

        return match (true) {
            str_contains($path, '/account/teams') => 'teams',
            str_contains($path, '/account/reminders'),
            str_contains($path, '/account/scheduled-purchases'),
            str_contains($path, '/account/price-alerts'),
            str_contains($path, '/account/stock-alerts') => 'automation',
            str_contains($path, '/account/datapin') => 'data-pins',
            str_contains($path, '/account/kyc') => 'kyc',
            str_contains($path, '/account/wallet') => 'wallet',
            str_contains($path, '/account/notifications') => 'notifications',
            str_contains($path, '/account') => 'home',
            default => 'notifications',
        };
    }

    public static function data(?int $notificationId, string $type, ?string $url): array
    {
        return [
            'notification_id' => $notificationId ? (string) $notificationId : '',
            'type' => Str::limit($type, 80, ''),
            'route' => self::fromUrl($url),
        ];
    }
}
