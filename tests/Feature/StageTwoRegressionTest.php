<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\News;
use App\Models\ProfileLocation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StageTwoRegressionTest extends TestCase
{
    use RefreshDatabase;

    private const LOCATION = [
        'name' => 'Gedung Uji', 'address' => 'Jalan Uji 88', 'operating_hours' => '09:00–15:00', 'phone' => '061 000000',
    ];

    public function test_map_form_accepts_only_google_embed_hosts_and_paths(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'owner']));
        $url = route('admin.profile.location.store');
        foreach (['https://example.com/maps/embed', 'https://www.google.com/maps', 'http://maps.google.com/maps/embed'] as $invalid) {
            $this->post($url, self::LOCATION + ['map_embed' => $invalid])->assertSessionHasErrors('map_embed');
        }
        $this->assertDatabaseCount('profile_locations', 0);

        $maps = 'https://maps.google.com/maps/embed?pb=fixture';
        $this->post($url, self::LOCATION + ['map_embed' => '<iframe src="' . $maps . '"></iframe>'])
            ->assertSessionDoesntHaveErrors();
        $this->assertDatabaseHas('profile_locations', ['map_embed' => $maps]);
    }

    public function test_account_changes_recheck_the_acting_owner_inside_the_transaction(): void
    {
        $first = User::factory()->create(['role' => 'owner']);
        $second = User::factory()->create(['role' => 'owner']);
        $transactionLevel = DB::transactionLevel();
        User::updating(function (User $user) use ($second, $transactionLevel) {
            if ($user->is($second) && $user->isDirty('role')) {
                $this->assertGreaterThan($transactionLevel, DB::transactionLevel());
            }
        });

        $this->actingAs($first)->put(route('admin.accounts.update', $second), [
            'full_name' => $second->full_name, 'username' => $second->username, 'role' => 'admin',
        ])->assertRedirect(route('admin.accounts.index'));

        // The second request still has the user object from before demotion.
        $this->actingAs($second)->delete(route('admin.accounts.destroy', $first))->assertForbidden();
        $this->put(route('admin.accounts.update', $first), [
            'full_name' => $first->full_name, 'username' => $first->username, 'role' => 'staff',
        ])->assertForbidden();
        $this->assertSame(1, User::where('role', 'owner')->count());
    }

    public function test_home_uses_only_cms_locations_and_photo_follows_the_record(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSee('Informasi lokasi dan jam buka museum belum tersedia.')
            ->assertDontSee('Jl. Brigjen Katamso No. 53');
        $owner = User::factory()->create(['role' => 'owner']);
        $first = ProfileLocation::create(self::LOCATION + ['building_photo' => 'musperin-1']);
        $this->actingAs($owner)->post(route('admin.profile.location.store'), array_replace(self::LOCATION, [
            'name' => 'Gedung Kedua', 'address' => 'Jalan Lokasi Kedua 55', 'building_photo' => 'musperin-2',
        ]))->assertSessionDoesntHaveErrors();
        $first->delete();

        $this->get(route('home'))->assertOk()
            ->assertSee('Jalan Lokasi Kedua 55')
            ->assertSee('src="' . asset('images/profile/musperin 2.jpg') . '"', false)
            ->assertDontSee('Jalan Uji 88');
    }

    public function test_calendar_excludes_completed_events_and_sorts_before_limit_or_pagination(): void
    {
        $this->travelTo(Carbon::parse('2026-01-20 10:00:00'));
        $defaults = ['type' => 'special', 'status' => 'active', 'image' => 'activities/uji.jpg', 'description' => 'Agenda uji'];
        Activity::create($defaults + ['name' => 'Agenda terdekat', 'start_date' => '2026-01-29', 'end_date' => '2026-02-02']);
        for ($i = 1; $i <= 13; $i++) {
            Activity::create($defaults + ['name' => "Agenda berikutnya {$i}", 'start_date' => '2026-03-' . ($i + 10)]);
            Activity::create($defaults + ['name' => "Acara selesai {$i}", 'start_date' => '2026-01-01', 'end_date' => '2026-01-19']);
        }

        $this->get(route('home'))->assertOk()
            ->assertSeeInOrder(['Agenda terdekat', 'Agenda berikutnya 1', 'Agenda berikutnya 2'])
            ->assertSee('29 Jan – 2 Feb 2026')
            ->assertDontSee('Agenda berikutnya 3')->assertDontSee('Acara selesai');
        $this->get(route('activities.index'))->assertOk()
            ->assertSeeInOrder(['Agenda terdekat', 'Agenda berikutnya 1', 'Agenda berikutnya 2'])
            ->assertSee('29 Jan – 2 Feb 2026')->assertDontSee('Acara selesai');
        $this->get(route('activities.index', ['page' => 2]))->assertOk()
            ->assertSee('Agenda berikutnya 13')->assertDontSee('Agenda terdekat');
    }

    public function test_news_server_enforces_tags_and_keeps_at_least_one_image(): void
    {
        $disk = Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'owner']));
        $data = ['title' => 'Judul Berita', 'author' => 'Admin', 'content' => 'Konten'];
        foreach (['', '+++', str_repeat('x', 256)] as $tag) {
            $this->post(route('admin.news.store'), $data + ['tags' => $tag, 'image_1' => UploadedFile::fake()->image('berita.jpg')])
                ->assertSessionHasErrors('tags');
        }
        $this->post(route('admin.news.store'), $data + ['tags' => 'Museum'])->assertSessionHasErrors('image_1');
        $this->assertDatabaseCount('news', 0);

        $news = News::create($data + ['slug' => 'judul-berita']);
        $image = $news->images()->create(['image' => 'news/original.jpg', 'position' => 1]);
        $disk->put($image->image, 'gambar asli');
        $this->put(route('admin.news.update', $news), $data + ['tags' => 'Museum', 'delete_image_ids' => [$image->id], 'image_1' => null])
            ->assertSessionHasErrors(['image_1' => 'Berita harus memiliki minimal satu gambar.']);
        $this->assertSame($image->id, $news->images()->sole()->id);
        $disk->assertExists($image->image);
    }

    public function test_activity_prices_respect_numeric_range_and_preserve_decimals(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'owner']));
        $data = ['name' => 'Kegiatan', 'type' => 'permanent', 'status' => 'active', 'description' => 'Isi', 'time' => '09:00', 'contact' => 'Museum'];
        foreach (['negatif 100', '-100', '10000000000', '0.1234'] as $price) {
            $this->post(route('admin.activities.store'), $data + ['price' => $price, 'image' => UploadedFile::fake()->image('acara.jpg')])
                ->assertSessionHasErrors('price');
        }
        $this->assertDatabaseCount('activities', 0);
        $this->post(route('admin.activities.store'), $data + ['price' => '9.999.999.999,99', 'image' => UploadedFile::fake()->image('acara.jpg')])
            ->assertRedirect(route('admin.activities.index'));
        $activity = Activity::sole();
        $this->assertSame('9999999999.99', $activity->price);
        $this->get(route('admin.activities.edit', $activity))->assertOk()->assertSee('9.999.999.999,99');
        $this->put(route('admin.activities.update', $activity), $data + ['price' => 'abc'])
            ->assertSessionHasErrors(['price' => 'Harga harus berupa angka.']);
    }

    public function test_public_visit_is_included_in_dashboard_hourly_and_monthly_counts(): void
    {
        $this->travelTo(Carbon::parse('2026-02-03 14:42:00'));
        $this->get(route('admin.visitors.today'))->assertUnauthorized()->assertJsonStructure(['message']);
        $this->get(route('news.index'))->assertOk();
        $this->assertDatabaseCount('visitors', 1);
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->getJson(route('admin.visitors.today'))->assertOk()
            ->assertJsonPath('labels.14', '14:00')->assertJsonPath('values.14', 1);
        $this->get(route('admin.dashboard'))->assertOk()->assertViewHas('monthlyVisitors', 1)
            ->assertViewHas('todayVisitors', fn ($series) => $series['values'][14] === 1)
            ->assertDontSee('/admin/api/visitors-today', false);
    }

    public function test_audit_name_and_role_survive_account_edits_and_removal_with_fallback_for_old_rows(): void
    {
        $actor = User::factory()->create(['role' => 'staff', 'full_name' => 'Nama Saat Kejadian']);
        $owner = User::factory()->create(['role' => 'owner', 'full_name' => 'Nama Owner Lama']);
        $this->actingAs($actor);
        $location = ProfileLocation::create(self::LOCATION);
        $log = AuditLog::where('target_type', ProfileLocation::class)->where('target_id', $location->id)->sole();
        $this->assertSame('Nama Saat Kejadian', $log->actor_name);
        $this->assertSame('staff', $log->actor_role);
        $log->update(['description' => 'Peristiwa dengan snapshot']);

        $this->actingAs($owner);
        $actor->update(['role' => 'admin', 'full_name' => 'Nama Setelah Edit']);
        $index = fn ($role) => route('admin.audit.index', ['role' => $role]);
        $this->get($index('admin'))->assertOk()->assertDontSee('Peristiwa dengan snapshot');
        $this->get($index('staff'))->assertOk()->assertSee('Nama Saat Kejadian')->assertSee('Peristiwa dengan snapshot');
        $actor->delete();

        AuditLog::create([
            'user_id' => $owner->id, 'action' => 'updated', 'target_type' => ProfileLocation::class,
            'target_id' => $location->id, 'description' => 'Peristiwa lama tanpa snapshot',
        ]);
        $this->get($index('staff'))->assertOk()->assertSee('Nama Saat Kejadian')->assertSee('Peristiwa dengan snapshot');
        $this->get($index('owner'))->assertOk()->assertSee('Peristiwa lama tanpa snapshot')->assertSee('Nama Owner Lama');
    }
}
