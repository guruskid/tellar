<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class NavLinkCrawlTest extends TestCase
{
    use DatabaseTransactions;

    public function test_sidebar_links_are_reachable_for_admin_and_user(): void
    {
        $admin = User::factory()->create([
            'role' => 2,
            'status' => 'active',
            'whatsappNumber' => '08030000001',
            'is_whatsapp_verified' => 1,
        ]);
        $user = User::factory()->create([
            'role' => 1,
            'status' => 'active',
            'whatsappNumber' => '08030000002',
            'is_whatsapp_verified' => 1,
        ]);

        foreach (['admin' => $admin, 'user' => $user] as $label => $actor) {
            $sections = $this->sidebarSections($label, $actor);

            $expectedSections = ['Workspace', 'Services', 'Automation', 'My account', 'Help & support', 'Session'];
            if ($label === 'admin') {
                $expectedSections = ['Workspace', 'Services', 'Automation', 'My account', 'Administration', 'Help & support', 'Session'];
            }

            $this->assertSame($expectedSections, $sections, "$label sidebar sections are not in the expected order");

            $links = $this->sidebarLinks($label, $actor);
            $this->assertNotEmpty($links);

            foreach ($links as $items) {
                foreach ($items as $text => $href) {
                    if (str_contains($href, 'signout')) {
                        continue;
                    }

                    $status = $this->actingAs($actor)->get($href)->getStatusCode();
                    $this->assertLessThan(400, $status, "$label nav link \"$text\" ($href) returned $status");
                }
            }

            $this->assertContains('DataDial', array_keys($links['Services']));
            $this->assertContains('Teams', array_keys($links['Workspace']));
            $this->assertContains('Personal Information', array_keys($links['My account']));
            $this->assertContains('Canned Responses', array_keys($links['Help & support']));

            $allLabels = array_merge(...array_map('array_keys', array_values($links)));
            $this->assertNotContains('Wallet Statement', $allLabels);
        }
    }

    private function sidebarSections(string $label, User $actor): array
    {
        $nav = $this->sidebar($label, $actor);
        $sections = [];

        foreach ($nav->getElementsByTagName('li') as $item) {
            if (str_contains($item->getAttribute('class'), 'account-nav-section-label')) {
                $sections[] = trim($item->textContent);
            }
        }

        return $sections;
    }

    private function sidebarLinks(string $label, User $actor): array
    {
        $nav = $this->sidebar($label, $actor);
        $links = [];
        $section = null;

        foreach ($nav->getElementsByTagName('li') as $item) {
            if (str_contains($item->getAttribute('class'), 'account-nav-section-label')) {
                $section = trim($item->textContent);
                $links[$section] = $links[$section] ?? [];
                continue;
            }

            $link = $item->getElementsByTagName('a')->item(0);
            if (! $link || $section === null) {
                continue;
            }

            $links[$section][trim($link->textContent)] = $link->getAttribute('href');
        }

        return $links;
    }

    private function sidebar(string $label, User $actor): \DOMElement
    {
        $response = $this->actingAs($actor)->get('/account');
        $response->assertOk();

        $dom = new \DOMDocument();
        @$dom->loadHTML($response->getContent());
        $xpath = new \DOMXPath($dom);
        $nav = $xpath->query("//ul[contains(concat(' ', normalize-space(@class), ' '), ' account-sidebar-nav ')]")->item(0);

        $this->assertInstanceOf(\DOMElement::class, $nav, "$label sidebar missing");

        return $nav;
    }
}
