<?php

namespace Tests\Feature;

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
