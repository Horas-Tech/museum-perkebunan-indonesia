<?php

namespace Tests\Feature;

use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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
        $this->post('/api/berita/nonexistent/share')->assertNotFound()
            ->assertJsonPath('message', 'Resource tidak ditemukan.');
    }

    public function test_browser_share_uses_one_update_and_counts_once_per_session(): void
    {
        $news = News::create([
            'title' => 'Berita Museum',
            'slug' => 'berita-museum',
            'author' => 'Redaksi',
            'content' => 'Isi berita',
        ]);
        $this->travel(1)->minute();
        $headers = ['Prefer' => 'return=minimal'];

        DB::flushQueryLog();
        DB::enableQueryLog();
        try {
            $this->post(route('news.share', $news->slug), [], $headers)->assertNoContent();
            $this->post(route('news.share', $news->slug), [], $headers)->assertNoContent();
            $queries = array_column(DB::getQueryLog(), 'query');
        } finally {
            DB::disableQueryLog();
        }

        $newsQueries = array_values(array_filter($queries, fn ($sql) => preg_match('/["`]news["`]/i', $sql)));
        $this->assertCount(1, $newsQueries);
        $this->assertStringStartsWith('update', strtolower($newsQueries[0]));
        $originalTimestamp = $news->updated_at;
        $news->refresh();
        $this->assertSame(1, (int) $news->share_count);
        $this->assertTrue($news->updated_at->equalTo($originalTimestamp));
    }
}
