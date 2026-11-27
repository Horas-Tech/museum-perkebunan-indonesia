<?php

namespace Tests\Feature;

use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_collections_page_loads(): void
    {
        $response = $this->get('/koleksi');
        $response->assertStatus(200);
    }

    public function test_activities_page_loads(): void
    {
        $response = $this->get('/kegiatan');
        $response->assertStatus(200);
    }

    public function test_news_page_loads(): void
    {
        $response = $this->get('/berita');
        $response->assertStatus(200);
    }

    public function test_returning_visitor_with_a_fresh_session_is_counted_once_per_day(): void
    {
        $this->freezeTime();

        $visitor = Visitor::create([
            'session_id' => 'returning-visitor',
            'visited_date' => today(),
            'visited_hour' => 8,
        ]);

        $this->withCookie('musperin_visitor_id', $visitor->session_id)
            ->get('/berita')
            ->assertOk()
            ->assertSessionHas('visitor_logged_' . today()->toDateString(), true);

        $this->assertDatabaseCount('visitors', 1);
        $this->assertDatabaseHas('visitors', [
            'id' => $visitor->id,
            'visited_hour' => 8,
        ]);
    }

    public function test_profile_page_loads(): void
    {
        $response = $this->get('/profil');
        $response->assertStatus(200);
    }

    public function test_nonexistent_page_returns_404(): void
    {
        $response = $this->get('/nonexistent-page');
        $response->assertStatus(404);
    }

    public function test_nonexistent_news_returns_404(): void
    {
        $response = $this->get('/berita/nonexistent-slug');
        $response->assertStatus(404);
    }

    public function test_nonexistent_collection_returns_404(): void
    {
        $response = $this->get('/koleksi/99999');
        $response->assertStatus(404);
    }
}
