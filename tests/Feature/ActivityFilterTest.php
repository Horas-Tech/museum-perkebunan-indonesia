<?php

namespace Tests\Feature;

use App\Models\Activity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_activities_page_renders_progressive_links_and_results_container_without_inline_onclick(): void
    {
        Activity::create([
            'name' => 'Pameran Artefak Teh',
            'type' => 'permanent',
            'description' => 'Koleksi alat teh permanen.',
            'image' => 'activities/teh.jpg',
            'status' => 'active',
        ]);

        $response = $this->get(route('activities.index', ['type' => 'permanent']));

        $response->assertOk()
            ->assertDontSee('onclick="window.location.href=', false)
            ->assertSee('id="activitiesResultsWrapper"', false)
            ->assertSee('id="activitiesResults"', false)
            ->assertSee('id="activitiesLoading"', false)
            ->assertSee('href="' . route('activities.index', ['type' => 'all']) . '"', false)
            ->assertSee('href="' . route('activities.index', ['type' => 'permanent']) . '"', false)
            ->assertSee('href="' . route('activities.index', ['type' => 'special']) . '"', false);

        $this->assertHasElementWithClasses($response->getContent(), ['tab-button', 'active'], ['data-type' => 'permanent', 'aria-current' => 'page'], 'a');
        $this->assertSame(1, $this->elementsWithClasses($response->getContent(), ['tab-button', 'active'], [], 'a')->length);
    }

    public function test_combined_type_and_description_search_preserves_query_across_tabs_and_pagination(): void
    {
        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-09-01'));
        // Create 13 matching special activities (triggers page 2 pagination)
        for ($i = 1; $i <= 13; $i++) {
            Activity::create([
                'name' => sprintf('Lokakarya Kopi #%02d', $i),
                'type' => 'special',
                'start_date' => '2026-09-10',
                'end_date' => '2026-09-12',
                'description' => 'Pelatihan teknik sangrai biji kopi pilihan.',
                'image' => 'activities/kopi.jpg',
                'status' => 'active',
                'created_at' => now()->subMinutes(20 - $i),
            ]);
        }

        // Permanent activity with same keyword in description — must be excluded when type=special
        Activity::create([
            'name' => 'Galeri Permanen Kopi',
            'type' => 'permanent',
            'description' => 'Sejarah sangrai kopi sejak abad ke-19.',
            'image' => 'activities/galeri.jpg',
            'status' => 'active',
        ]);

        // Inactive special activity with same keyword — must be excluded
        Activity::create([
            'name' => 'Lokakarya Nonaktif',
            'type' => 'special',
            'description' => 'Arsip pelatihan sangrai lama.',
            'image' => 'activities/arsip.jpg',
            'status' => 'inactive',
        ]);

        $response = $this->get(route('activities.index', [
            'type' => 'special',
            'search' => 'sangrai',
        ]));

        $response->assertOk()
            ->assertSee('Lokakarya Kopi #13')
            ->assertDontSee('Lokakarya Kopi #01')
            ->assertDontSee('Galeri Permanen Kopi')
            ->assertDontSee('Lokakarya Nonaktif')
            ->assertSee('href="' . e(route('activities.index', ['type' => 'permanent', 'search' => 'sangrai'])) . '"', false)
            ->assertSee('type=special', false)
            ->assertSee('search=sangrai', false)
            ->assertSee('page=2', false);

        // Page 2 also respects both type=special and search=sangrai
        $this->get(route('activities.index', [
            'type' => 'special',
            'search' => 'sangrai',
            'page' => 2,
        ]))
            ->assertOk()
            ->assertSee('Lokakarya Kopi #01')
            ->assertDontSee('Galeri Permanen Kopi');
    }

    public function test_invalid_type_parameter_falls_back_to_all(): void
    {
        Activity::create([
            'name' => 'Pameran Karet Nusantara',
            'type' => 'permanent',
            'description' => 'Dokumentasi perkebunan karet.',
            'image' => 'activities/karet.jpg',
            'status' => 'active',
        ]);

        $response = $this->get(route('activities.index', ['type' => 'unknown']))
            ->assertOk()
            ->assertSee('Pameran Karet Nusantara');

        $this->assertHasElementWithClasses($response->getContent(), ['tab-button', 'active'], ['data-type' => 'all', 'aria-current' => 'page'], 'a');
    }
}
