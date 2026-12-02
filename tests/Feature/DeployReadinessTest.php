<?php

namespace Tests\Feature;

use App\Models\Collection;
use App\Models\CollectionCategory;
use App\Models\News;
use App\Models\NewsImage;
use App\Models\User;
use App\Models\Visitor;
use App\Services\ImageOptimizer;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Regression tests for the findings in Audit_Check.md (28 November 2026).
 */
class DeployReadinessTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): User
    {
        return User::factory()->create(['role' => 'owner', 'full_name' => 'Pemilik Uji']);
    }

    public function test_array_query_parameters_never_cause_server_errors(): void
    {
        foreach ([
            '/koleksi?search[]=a', '/koleksi?category[]=1', '/berita?search[]=a',
            '/berita?tag[]=x', '/kegiatan?search[]=a', '/kegiatan?type[]=x',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $owner = $this->owner();
        foreach ([
            '/admin/koleksi?search[]=a', '/admin/berita?search[]=a', '/admin/kegiatan?search[]=a',
            '/admin/akun?search[]=a', '/admin/histori?search[]=a', '/admin/histori?role[]=x',
            '/admin/histori?action[]=x&object[]=y&date[]=z',
        ] as $url) {
            $this->actingAs($owner)->get($url)->assertOk();
        }
    }

    public function test_search_treats_like_wildcards_literally(): void
    {
        $category = CollectionCategory::create(['name' => 'Alat']);
        Collection::create(['name' => 'Timbangan Kuno', 'category_id' => $category->id, 'description' => 'x', 'image' => 'collections/a.jpg']);
        Collection::create(['name' => 'Diskon 50% Arsip', 'category_id' => $category->id, 'description' => 'x', 'image' => 'collections/b.jpg']);

        $this->get('/koleksi?search=%25')
            ->assertOk()
            ->assertSee('Diskon 50% Arsip')
            ->assertDontSee('Timbangan Kuno');

        $this->get('/koleksi?search=_')
            ->assertOk()
            ->assertDontSee('Timbangan Kuno');
    }

    public function test_public_collection_filter_hides_empty_categories(): void
    {
        $used = CollectionCategory::create(['name' => 'Peralatan Dapur']);
        CollectionCategory::create(['name' => 'Kategori Kosong']);
        Collection::create(['name' => 'Kompor', 'category_id' => $used->id, 'description' => 'x', 'image' => 'collections/k.jpg']);

        $this->get('/koleksi')
            ->assertOk()
            ->assertSee('Peralatan Dapur')
            ->assertDontSee('Kategori Kosong');
    }

    public function test_collection_detail_route_only_accepts_numeric_ids(): void
    {
        $category = CollectionCategory::create(['name' => 'Alat']);
        $collection = Collection::create(['name' => 'Brankas', 'category_id' => $category->id, 'description' => 'x', 'image' => 'collections/br.jpg']);

        $this->get('/koleksi/' . $collection->id)->assertOk();
        $this->get('/koleksi/' . $collection->id . 'abc')->assertNotFound();
    }

    public function test_validation_messages_are_translated_instead_of_raw_keys(): void
    {
        $response = $this->actingAs($this->owner())
            ->from(route('admin.accounts.create'))
            ->post(route('admin.accounts.store'), [
                'full_name' => '',
                'username' => 'staf_baru',
                'password' => 'abc',
                'password_confirmation' => 'xyz',
                'role' => 'staff',
            ]);

        $response->assertSessionHasErrors(['full_name', 'password']);
        $messages = session('errors')->all();

        $this->assertNotEmpty($messages);
        foreach ($messages as $message) {
            $this->assertStringNotContainsString('validation.', $message);
        }
        $this->assertContains('Nama lengkap wajib diisi.', $messages);
    }

    public function test_account_passwords_require_eight_characters_with_letters_and_numbers(): void
    {
        $owner = $this->owner();
        $payload = ['full_name' => 'Staf Baru', 'username' => 'staf_baru', 'role' => 'staff'];

        $this->actingAs($owner)->post(route('admin.accounts.store'), $payload + [
            'password' => 'abcdefgh', 'password_confirmation' => 'abcdefgh',
        ])->assertSessionHasErrors('password');

        $this->actingAs($owner)->post(route('admin.accounts.store'), $payload + [
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', ['username' => 'staf_baru']);
    }

    public function test_org_member_numbers_are_bounded_to_prevent_database_overflow(): void
    {
        $this->actingAs($this->owner())
            ->post(route('admin.profile.org.store'), [
                'name' => 'Ahmad', 'position_title' => 'Direktur',
                'position_number' => '99999999999', 'is_staff' => '0',
            ])
            ->assertSessionHasErrors('position_number');

        $this->actingAs($this->owner())
            ->post(route('admin.profile.org.store'), [
                'is_staff' => '1', 'staff_division' => 'Konservasi', 'staff_count' => '99999999999',
            ])
            ->assertSessionHasErrors('staff_count');
    }

    public function test_security_headers_are_sent_and_admin_is_not_indexed(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeaderMissing('X-Robots-Tag');

        $this->get('/admin/login')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_bots_and_uptime_monitors_are_not_counted_as_visitors(): void
    {
        foreach (['Googlebot/2.1 (+http://www.google.com/bot.html)', 'UptimeRobot/2.0', 'curl/8.4.0', ''] as $agent) {
            $this->withHeader('User-Agent', $agent)->get('/')->assertOk();
            $this->flushSession();
        }
        $this->assertSame(0, Visitor::count());

        $this->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131.0 Safari/537.36')
            ->get('/')
            ->assertOk();
        $this->assertSame(1, Visitor::count());
    }

    public function test_seeder_refuses_weak_owner_password_outside_local_and_testing(): void
    {
        $this->app['env'] = 'staging';
        config(['app.admin_default.password' => 'changeme123']);

        try {
            $this->seed(DatabaseSeeder::class);
            $this->fail('Seeder seharusnya menolak password default di luar local/testing.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('ADMIN_DEFAULT_PASSWORD', $exception->getMessage());
        }

        $this->assertDatabaseCount('users', 0);
    }

    public function test_seeder_reads_owner_credentials_from_config_so_config_cache_is_safe(): void
    {
        $this->app['env'] = 'staging';
        config(['app.admin_default.username' => 'pemilik', 'app.admin_default.password' => 'Kata-Sandi-Kuat-2026']);

        $this->seed(DatabaseSeeder::class);

        $owner = User::where('username', 'pemilik')->firstOrFail();
        $this->assertSame('owner', $owner->role);
        $this->assertTrue(Hash::check('Kata-Sandi-Kuat-2026', $owner->password));
    }

    public function test_news_detail_exposes_open_graph_metadata_and_webp_sources(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('news/utama.jpg', 'original');
        Storage::disk('public')->put('news/utama.webp', 'variant');

        $news = News::create([
            'title' => 'Pameran "Teh & Kopi" Dibuka',
            'slug' => 'pameran-teh-kopi',
            'author' => 'Tim Musperin',
            'content' => "Paragraf pertama berita.\n\nParagraf kedua.",
        ]);
        NewsImage::create(['news_id' => $news->id, 'image' => 'news/utama.jpg', 'position' => 1]);

        $this->get(route('news.show', $news->slug))
            ->assertOk()
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('<meta property="og:title" content="Pameran &quot;Teh &amp; Kopi&quot; Dibuka - Museum Perkebunan Indonesia">', false)
            ->assertSee('<meta property="og:image" content="' . asset('storage/news/utama.jpg') . '">', false)
            ->assertSee('<meta name="description" content="Paragraf pertama berita. Paragraf kedua.">', false)
            ->assertSee('<source srcset="' . asset('storage/news/utama.webp') . '" type="image/webp">', false)
            ->assertDontSee('&amp;amp;', false);
    }

    public function test_webp_variant_respects_exif_orientation_of_phone_photos(): void
    {
        if (!function_exists('imagewebp') || !function_exists('exif_read_data')) {
            $this->markTestSkipped('GD WebP atau ekstensi exif tidak tersedia.');
        }

        Storage::fake('public');

        // 40x20 landscape pixels tagged "rotate 90° clockwise" (Orientation = 6),
        // exactly how phone cameras store portrait photos.
        $image = imagecreatetruecolor(40, 20);
        ob_start();
        imagejpeg($image);
        $jpeg = (string) ob_get_clean();

        $tiff = "MM\x00\x2A\x00\x00\x00\x08" . "\x00\x01" . "\x01\x12\x00\x03\x00\x00\x00\x01\x00\x06\x00\x00" . "\x00\x00\x00\x00";
        $app1 = "Exif\x00\x00" . $tiff;
        $jpegWithExif = "\xFF\xD8" . "\xFF\xE1" . pack('n', strlen($app1) + 2) . $app1 . substr($jpeg, 2);

        Storage::disk('public')->put('activities/portrait.jpg', $jpegWithExif);
        ImageOptimizer::createWebpVariant('activities/portrait.jpg');

        [$width, $height] = getimagesize(Storage::disk('public')->path('activities/portrait.webp'));
        $this->assertSame([20, 40], [$width, $height]);
    }
}
