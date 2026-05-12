<?php

namespace Tests\Feature;

use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShareApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_share_increments_count(): void
    {
        $news = News::create([
            'title' => 'Test News',
            'slug' => 'test-news',
            'author' => 'Test Author',
            'content' => 'Test content here.',
        ]);

        $response = $this->postJson('/api/berita/test-news/share');

        $response->assertStatus(200);
        $response->assertJson(['success' => true, 'new_count' => 1]);
        $this->assertDatabaseHas('news', ['slug' => 'test-news', 'share_count' => 1]);
    }

    public function test_share_nonexistent_news_returns_404(): void
    {
        $response = $this->postJson('/api/berita/nonexistent/share');
        $response->assertStatus(404);
    }
}
