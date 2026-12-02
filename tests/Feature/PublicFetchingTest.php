<?php

namespace Tests\Feature;

use App\Models\Collection;
use App\Models\News;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PublicFetchingTest extends TestCase
{
    use RefreshDatabase;

    public function test_listing_requests_share_the_same_fragment_with_or_without_layout(): void
    {
        foreach (['activities.index', 'collections.index', 'news.index'] as $route) {
            $url = route($route, ['search' => 'museum']);
            $page = $this->get($url)->assertOk()->assertHeader('Vary', 'X-Requested-With')
                ->assertSee('<!DOCTYPE html>', false);
            $fragment = $this->get($url, ['X-Requested-With' => 'XMLHttpRequest'])
                ->assertOk()->assertHeader('Vary', 'X-Requested-With')
                ->assertSee('data-filter-list', false)->assertSee('value="museum"', false)
                ->assertDontSee('<!DOCTYPE html>', false);

            $this->assertStringContainsString(trim($fragment->getContent()), $page->getContent());
        }
    }

    public function test_cached_news_tags_follow_pivot_changes_and_soft_deletion(): void
    {
        config(['cache.default' => 'database']);
        $news = $this->createNews();
        $tag = Tag::create(['name' => 'Arsip Museum', 'slug' => 'arsip-museum']);
        $url = route('news.index', ['tag' => $tag->slug]);

        $this->get(route('news.index'))->assertOk()->assertDontSee($url);
        $this->assertTrue(Cache::has(Tag::PUBLIC_FILTER_CACHE_KEY));

        $news->tags()->attach($tag);
        $this->get(route('news.index'))->assertOk()->assertSee($url);
        $news->delete();
        $this->get(route('news.index'))->assertOk()->assertDontSee($url);
        $news->restore();
        $this->get(route('news.index'))->assertOk()->assertSee($url);
        $news->tags()->detach();
        $this->get(route('news.index'))->assertOk()->assertDontSee($url);
    }

    public function test_card_excerpt_is_updated_and_detail_views_keep_original_edit_times(): void
    {
        $news = $this->createNews();
        $content = '<p>Isi terbaru. '.str_repeat('Perkebunan ', 200).'Penutup artikel.</p>';
        $news->update(['content' => $content]);
        $collection = Collection::create(['name' => 'Koleksi Museum', 'description' => 'Isi', 'image' => 'koleksi.jpg']);
        $this->travel(1)->minute();

        $this->get(route('news.index'))->assertOk()->assertSee('Isi terbaru.')->assertDontSee('Penutup artikel.');
        $this->get(route('news.show', $news->slug))->assertOk()->assertSee('Penutup artikel.')->assertSee('1 kali dibaca');
        $this->get(route('collections.show', $collection->id))->assertOk()->assertSee('1 kali dilihat');
        $this->assertTrue($news->updated_at->equalTo($news->fresh()->updated_at));
        $this->assertTrue($collection->updated_at->equalTo($collection->fresh()->updated_at));
    }

    private function createNews(): News
    {
        return News::create([
            'title' => 'Kabar Terbaru',
            'slug' => 'kabar-terbaru',
            'author' => 'Redaksi',
            'content' => 'Isi lama.',
        ]);
    }
}
