<?php

namespace Tests\Unit;

use Tests\TestCase;

class AppUrlConfigTest extends TestCase
{
    public function test_app_url_is_a_full_absolute_url(): void
    {
        $appUrl = config('app.url');

        $this->assertNotEmpty($appUrl);
        $this->assertMatchesRegularExpression('/^https?:\/\//', $appUrl);

        $parts = parse_url($appUrl);

        $this->assertArrayHasKey('scheme', $parts);
        $this->assertArrayHasKey('host', $parts);
    }
}
