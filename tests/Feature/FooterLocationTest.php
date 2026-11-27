<?php

namespace Tests\Feature;

use App\Models\ProfileLocation;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FooterLocationTest extends TestCase
{
    use RefreshDatabase;

    private function footerHtml(string $url): string
    {
        $html = $this->get($url)->assertOk()->getContent();
        $dom = new DOMDocument();
        @$dom->loadHTML('<?xml encoding="utf-8" ?>'.$html);

        return $dom->saveHTML((new DOMXPath($dom))->query('//footer')->item(0));
    }

    public function test_deleting_the_last_location_removes_hours_and_maps_from_the_public_footer(): void
    {
        $location = ProfileLocation::create([
            'name' => 'Gedung Uji',
            'address' => 'Jalan Uji 123',
            'operating_hours' => 'Senin, 09:00–15:00',
            'phone' => '061123456',
            'facilities' => [],
        ]);

        foreach (['/', '/profil'] as $url) {
            $footer = $this->footerHtml($url);
            $this->assertStringContainsString('Gedung Uji', $footer);
            $this->assertStringContainsString('09:00', $footer);
            $this->assertStringContainsString('Jalan Uji 123', $footer);
            $this->assertStringContainsString('maps/search/', $footer);
        }

        $location->delete();

        foreach (['/', '/profil'] as $url) {
            $footer = $this->footerHtml($url);
            $this->assertStringNotContainsString('site-footer__hours', $footer);
            $this->assertStringNotContainsString('site-footer__locations', $footer);
            $this->assertStringNotContainsString('maps/search/', $footer);
            $this->assertStringNotContainsString('Musperin 1', $footer);
            $this->assertStringNotContainsString('Musperin 2', $footer);
            $this->assertStringNotContainsString('Gedung Uji', $footer);
            $this->assertStringContainsString('Menu Cepat', $footer);
            $this->assertStringContainsString('info@musperin.id', $footer);
        }
    }
}
