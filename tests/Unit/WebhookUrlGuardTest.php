<?php

namespace Tests\Unit;

use App\Services\WebhookUrlGuard;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class WebhookUrlGuardTest extends TestCase
{
    #[DataProvider('unsafeUrls')]
    public function test_it_rejects_non_https_and_ip_literal_destinations(string $url): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new WebhookUrlGuard())->resolvePublicDestination($url);
    }

    public static function unsafeUrls(): array
    {
        return [
            'plain http' => ['http://example.com/webhook'],
            'loopback ip' => ['https://127.0.0.1/webhook'],
            'private ip' => ['https://192.168.1.1/webhook'],
            'embedded credentials' => ['https://user:pass@example.com/webhook'],
        ];
    }
}
