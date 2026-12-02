<?php

namespace Tests\Feature;

use App\Models\Collection;
use App\Models\CollectionCategory;
use App\Models\OrgMember;
use App\Models\ProfileLocation;
use App\Models\User;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendImportantBatch1Test extends TestCase
{
    use RefreshDatabase;

    public function test_admin_profile_preserves_active_tab_open_form_and_scoped_old_inputs_on_validation_error(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $location = ProfileLocation::create([
            'name' => 'Musperin Lama',
            'address' => 'Jl. Brigjen Katamso',
            'operating_hours' => '08:00 - 16:00',
            'phone' => '061-123456',
            'facilities' => ['Parkir'],
        ]);

        $updateUrl = route('admin.profile.location.update', $location);

        // Trigger validation error on PUT location update (invalid map_embed) via HTML form POST + _method=PUT
        $html = $this->actingAs($owner)
            ->from(route('admin.profile.index'))
            ->followingRedirects()
            ->post($updateUrl, [
                '_method' => 'PUT',
                '_profile_tab' => 'location',
                '_profile_form' => 'location-form',
                '_profile_action' => $updateUrl,
                'name' => 'Musperin Gedung Utama',
                'address' => 'Jl. Pemuda Baru No. 10',
                'operating_hours' => '09:00 - 17:00',
                'phone' => '061-999888',
                'facilities' => ['Perpustakaan', 'Ruang Audio Visual'],
                'map_embed' => 'https://evil.example.com/not-google-maps',
            ])
            ->assertOk()
            ->getContent();

        $dom = new DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);

        // Location tab must be active instead of resetting to History
        $locationTabContent = $xpath->query('//*[@id="location"]')->item(0);
        $historyTabContent = $xpath->query('//*[@id="history"]')->item(0);
        $this->assertNotNull($locationTabContent);
        $this->assertStringContainsString('active', $locationTabContent->getAttribute('class'));
        $this->assertStringNotContainsString('active', $historyTabContent->getAttribute('class'));

        // Validation banner must render
        $this->assertStringContainsString('Terjadi kesalahan validasi', $html);

        // Location form container must remain open (not .hidden) and in PUT mode
        $locationForm = $xpath->query('//*[@id="location-form"]')->item(0);
        $this->assertNotNull($locationForm);
        $this->assertStringNotContainsString('hidden', $locationForm->parentNode->getAttribute('class'), 'Form parent classes: ' . $locationForm->parentNode->getAttribute('class'));
        $this->assertSame($updateUrl, $locationForm->getAttribute('action'));

        $locationMethod = $xpath->query('//*[@id="location-method"]')->item(0);
        $this->assertSame('PUT', $locationMethod->getAttribute('value'));
        $this->assertStringContainsString('Perbarui Lokasi', $html);

        // Scoped old('name') populates #location-name without leaking into #staff-name or #partner-name
        $this->assertSame('Musperin Gedung Utama', $xpath->query('//*[@id="location-name"]')->item(0)->getAttribute('value'));
        $this->assertSame('', $xpath->query('//*[@id="staff-name"]')->item(0)->getAttribute('value'));
        $this->assertSame('', $xpath->query('//*[@id="partner-name"]')->item(0)->getAttribute('value'));

        // Successful save flashes active_tab so redirect stays on the edited tab
        $this->actingAs($owner)
            ->from(route('admin.profile.index'))
            ->put($updateUrl, [
                '_profile_tab' => 'location',
                '_profile_form' => 'location-form',
                'name' => 'Musperin Gedung Utama',
                'address' => 'Jl. Pemuda Baru No. 10',
                'operating_hours' => '09:00 - 17:00',
                'phone' => '061-999888',
                'facilities' => ['Perpustakaan'],
                'map_embed' => '',
            ])
            ->assertRedirect(route('admin.profile.index'))
            ->assertSessionHas('active_tab', 'location');
    }

    public function test_org_member_avatars_use_visible_icons_and_local_initials_without_external_placeholder(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        OrgMember::create([
            'name' => 'Ahmad Syafii',
            'position_title' => 'Direktur Museum',
            'position_number' => 1,
            'is_staff' => false,
        ]);
        OrgMember::create([
            'is_staff' => true,
            'staff_division' => 'Konservasi',
            'staff_count' => 4,
            'position_title' => 'Tim Konservasi',
        ]);

        $this->get(route('profile'))
            ->assertOk()
            ->assertDontSee('color: white;', false)
            ->assertSee('fa-user', false)
            ->assertSee('fa-user-friends', false);

        $adminHtml = $this->actingAs($owner)
            ->get(route('admin.profile.index'))
            ->assertOk()
            ->assertDontSee('via.placeholder.com', false)
            ->assertSee('>AS<', false)
            ->getContent();

        $this->assertHasElementWithClasses($adminHtml, ['avatar-fallback']);
    }

    public function test_site_header_class_is_scoped_separately_from_collection_detail_article_header(): void
    {
        $category = CollectionCategory::create(['name' => 'Alat Perkebunan']);
        $collection = Collection::create([
            'name' => 'Timbangan Karet Antik',
            'category_id' => $category->id,
            'description' => 'Koleksi timbangan karet bersejarah.',
            'image' => 'collections/timbangan.jpg',
        ]);

        $html = $this->get(route('collections.show', $collection->id))
            ->assertOk()
            ->getContent();

        $dom = new DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);

        $siteHeaders = $xpath->query('//header[contains(concat(" ", normalize-space(@class), " "), " site-header ")]');
        $articleHeaders = $xpath->query('//article[contains(@class, "detail-info")]/header');

        $this->assertSame(1, $siteHeaders->length);
        $this->assertSame(1, $articleHeaders->length);

        // The article header may carry layout utilities, but never the global
        // site header class whose sticky/navigation styles would leak into it.
        $articleHeaderClasses = preg_split('/\s+/', trim($articleHeaders->item(0)->getAttribute('class'))) ?: [];
        $this->assertNotContains('site-header', $articleHeaderClasses);
        $this->assertEmpty(array_filter($articleHeaderClasses, fn (string $class) => str_starts_with($class, 'site-header')));
    }
}
