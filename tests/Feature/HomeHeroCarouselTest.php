<?php

namespace Tests\Feature;

use App\Models\Carousel;
use App\Models\User;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class HomeHeroCarouselTest extends TestCase
{
    use RefreshDatabase;

    private function homeDom(): DOMXPath
    {
        $html = $this->get('/')->assertOk()->getContent();
        $dom = new DOMDocument();
        @$dom->loadHTML('<?xml encoding="utf-8" ?>'.$html);

        return new DOMXPath($dom);
    }

    public function test_no_active_banners_hides_banner_section_and_keeps_building_hero(): void
    {
        Carousel::create(['image' => 'carousels/inactive.jpg', 'is_active' => false]);

        $xpath = $this->homeDom();
        $images = $xpath->query('//*[@data-hero-slide]/picture/img');
        $this->assertCount(1, $images);
        $this->assertSame(asset('images/profile/bangunan.jpg'), $images[0]->getAttribute('src'));
        $this->assertSame('eager', $images[0]->getAttribute('loading'));
        $preloads = $xpath->query('//head/link[@rel="preload" and @as="image"]');
        $sources = $xpath->query('//*[@data-hero-slide]/picture/source');
        $this->assertCount(2, $preloads);
        $this->assertCount(2, $sources);
        foreach ($preloads as $index => $preload) {
            $this->assertSame($sources[$index]->getAttribute('srcset'), $preload->getAttribute('href'));
            $this->assertSame('image/webp', $sources[$index]->getAttribute('type'));
            $this->assertSame('image/webp', $preload->getAttribute('type'));
        }
        $this->assertSame($sources[0]->getAttribute('media'), $preloads[0]->getAttribute('media'));
        $this->assertCount(0, $xpath->query('//*[@data-hero-dot]'));
        $this->assertCount(0, $xpath->query('//*[@data-banner-carousel]'));
        $this->assertCount(0, $xpath->query('//section[@class="home-banners"]'));
    }

    public function test_one_active_banner_has_no_controls_and_is_separate_from_hero_without_changing_records(): void
    {
        Carousel::create(['image' => 'carousels/photo.jpg', 'is_active' => true]);
        Carousel::create(['image' => 'carousels/hidden.jpg', 'is_active' => false]);
        $before = Carousel::all()->toArray();

        $xpath = $this->homeDom();
        $images = $xpath->query('//*[@data-banner-slide]//img');
        $this->assertCount(1, $images);
        $this->assertSame(asset('storage/carousels/photo.jpg'), $images[0]->getAttribute('src'));
        $this->assertSame('Banner Museum Perkebunan Indonesia', $images[0]->getAttribute('alt'));
        $this->assertSame('eager', $images[0]->getAttribute('loading'));
        $this->assertCount(0, $xpath->query('//*[@data-banner-dot or @data-banner-prev or @data-banner-next]'));
        $this->assertCount(1, $xpath->query('//*[@data-hero-slide]/picture/img'));
        $this->assertCount(0, $xpath->query('//*[@data-hero-carousel]//img[contains(@src, "carousels/")]'));
        $this->assertCount(1, $xpath->query('//*[@data-hero-carousel]//h1'));
        $this->assertCount(1, $xpath->query('//*[@data-banner-carousel]/ancestor::section[1]/preceding-sibling::section[1][@data-hero-carousel]'));
        $this->assertCount(1, $xpath->query('//*[@data-banner-carousel]/ancestor::section[1]/following-sibling::section[1][@id="info-kunjungan"]'));
        $this->assertCount(0, $xpath->query('//*[@data-banner-carousel]//h1 | //*[@data-banner-carousel]//h2 | //*[@data-banner-carousel]//*[contains(@class, "overlay")]'));
        $this->assertSame($before, Carousel::all()->toArray());
    }

    public function test_active_slides_follow_admin_order_and_refresh_when_status_changes(): void
    {
        $later = Carousel::create(['image' => 'carousels/later.jpg', 'sort_order' => 8, 'is_active' => true]);
        Carousel::create(['image' => 'carousels/first.jpg', 'sort_order' => 2, 'is_active' => true]);
        Carousel::create(['image' => 'carousels/hidden.jpg', 'sort_order' => 1, 'is_active' => false]);

        $xpath = $this->homeDom();
        $images = $xpath->query('//*[@data-banner-slide]//img');
        $this->assertCount(2, $images);
        $this->assertSame(asset('storage/carousels/first.jpg'), $images[0]->getAttribute('src'));
        $this->assertSame(asset('storage/carousels/later.jpg'), $images[1]->getAttribute('src'));
        $this->assertSame('lazy', $images[1]->getAttribute('loading'));
        $this->assertCount(2, $xpath->query('//*[@data-banner-dot]'));
        $this->assertCount(2, $xpath->query('//button[@data-banner-prev or @data-banner-next][@aria-label]'));
        $this->assertCount(1, $xpath->query('//*[@data-banner-slide][@hidden]'));

        $later->update(['is_active' => false]);
        $this->assertCount(1, $this->homeDom()->query('//*[@data-banner-slide]'));
    }

    public function test_optional_banner_title_supplies_alt_without_changing_the_hero(): void
    {
        foreach (['title', 'judul'] as $field) {
            Cache::put('public:carousels', [[
                'id' => 1, 'image' => 'carousels/photo.jpg', 'sort_order' => 1, 'is_active' => true,
                $field => 'Ruang pamer & sejarah',
            ]]);
            $xpath = $this->homeDom();
            $this->assertSame('Ruang pamer & sejarah', $xpath->query('//*[@data-banner-slide]//img')[0]->getAttribute('alt'));
            $this->assertSame(asset('images/profile/bangunan.jpg'), $xpath->query('//*[@data-hero-slide]/picture/img')[0]->getAttribute('src'));
            $this->assertSame('Museum Perkebunan Indonesia', $xpath->query('//*[@data-hero-carousel]//h1')[0]->textContent);
        }
    }

    public function test_other_public_pages_keep_compact_headers_without_carousels(): void
    {
        Carousel::create(['image' => 'carousels/photo.jpg', 'is_active' => true]);

        foreach (['/koleksi', '/kegiatan', '/berita', '/profil'] as $url) {
            $response = $this->get($url)->assertOk()
                ->assertDontSee('data-hero-carousel', false)
                ->assertDontSee('data-banner-carousel', false)
                ->assertDontSee('storage/carousels/photo.jpg', false);

            $this->assertHasElementWithClasses($response->getContent(), ['m-page-header'], [], 'section');
        }
    }

    public function test_admin_shared_add_and_edit_input_has_guidance_and_preview_before_saving(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $carousel = Carousel::create(['image' => 'carousels/photo.jpg', 'is_active' => true]);

        $this->actingAs($owner)->get(route('admin.carousels.index'))->assertOk()
            ->assertSee('aria-describedby="carouselImageHelp"', false)
            ->assertSee('Ukuran disarankan 2000×400 px (rasio 5:1). Gambar dengan rasio lain akan dipotong otomatis. Letakkan teks penting di tengah gambar.')
            ->assertSee('id="carouselPreviewImage"', false)
            ->assertSee('id="saveCarouselBtn"', false)
            ->assertSee('id="storeForm"', false)
            ->assertSee('id="updateForm-'.$carousel->id.'"', false)
            ->assertSee('RASIO 5:1');
    }
}
