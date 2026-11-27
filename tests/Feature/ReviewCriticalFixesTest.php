<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\News;
use App\Models\NewsImage;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReviewCriticalFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_first_news_image_promotes_remaining_image_to_position_one_and_preserves_new_uploads(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);

        $news = News::create([
            'title' => 'Berita Gambar Uji',
            'slug' => 'berita-gambar-uji',
            'author' => 'Penulis Uji',
            'content' => 'Isi berita untuk pengujian urutan gambar.',
        ]);

        $firstImage = NewsImage::create([
            'news_id' => $news->id,
            'image' => UploadedFile::fake()->image('first.jpg')->store('news', 'public'),
            'position' => 1,
        ]);
        $secondImage = NewsImage::create([
            'news_id' => $news->id,
            'image' => UploadedFile::fake()->image('second.jpg')->store('news', 'public'),
            'position' => 2,
        ]);

        $this->actingAs($owner)->put(route('admin.news.update', $news), [
            'title' => 'Berita Gambar Uji',
            'author' => 'Penulis Uji',
            'content' => 'Isi berita untuk pengujian urutan gambar.',
            'tags' => 'Sejarah',
            'delete_image_ids' => [$firstImage->id],
            'image_2' => UploadedFile::fake()->image('third.jpg'),
        ])->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseMissing('news_images', ['id' => $firstImage->id]);
        $this->assertSame(1, (int) $secondImage->fresh()->position);
        $this->assertSame(2, $news->images()->count());
        $this->assertNotNull($news->images()->where('position', 2)->first());
    }

    public function test_creating_news_with_only_second_image_slot_populates_position_one(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->post(route('admin.news.store'), [
            'title' => 'Berita Slot Kedua',
            'author' => 'Penulis Uji',
            'content' => 'Konten berita baru.',
            'tags' => 'Koleksi',
            'image_2' => UploadedFile::fake()->image('slot2.jpg'),
        ])->assertRedirect(route('admin.news.index'));

        $created = News::where('title', 'Berita Slot Kedua')->firstOrFail();
        $this->assertNotNull($created->images()->where('position', 1)->first());
    }

    public function test_admin_activities_index_can_be_rendered_multiple_times_without_redeclaring_helper(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        Activity::create([
            'name' => 'Pameran Kopi Nusantara',
            'type' => 'special',
            'start_date' => '2026-08-17',
            'end_date' => '2026-08-20',
            'time' => '09:00 - 16:00 WIB',
            'contact' => '+62 812-0000-0000',
            'description' => 'Deskripsi pameran kopi.',
            'image' => 'activities/sample.jpg',
            'status' => 'active',
        ]);

        $this->actingAs($owner)
            ->get(route('admin.activities.index'))
            ->assertOk()
            ->assertSee('17/08/2026 s.d. 20/08/2026');

        $this->actingAs($owner)
            ->get(route('admin.activities.index'))
            ->assertOk()
            ->assertSee('17/08/2026 s.d. 20/08/2026');
    }

    public function test_news_with_symbol_only_title_generates_fallback_slug_and_skips_empty_slug_tags(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->post(route('admin.news.store'), [
            'title' => '+++',
            'author' => 'Penulis Uji',
            'content' => 'Konten berita simbol.',
            'tags' => '+++, ???, Sejarah Perkebunan',
            'image_1' => UploadedFile::fake()->image('hero.jpg'),
        ])->assertRedirect(route('admin.news.index'));

        $news = News::where('title', '+++')->firstOrFail();
        $this->assertNotSame('', $news->slug);
        $this->assertStringStartsWith('berita-', $news->slug);
        $this->assertFalse(Tag::where('slug', '')->exists());
        $this->assertSame(['Sejarah Perkebunan'], $news->tags()->pluck('name')->all());

        $this->get(route('news.show', $news->slug))
            ->assertOk()
            ->assertSee('Konten berita simbol.');
    }

    public function test_public_activities_search_matches_description_while_preserving_active_status_filter(): void
    {
        Activity::create([
            'name' => 'Workshop Kopi Nusantara',
            'type' => 'special',
            'start_date' => '2026-09-01',
            'end_date' => '2026-09-02',
            'time' => '09:00 - 15:00 WIB',
            'contact' => '+62 812-1111-2222',
            'description' => 'Pelatihan teknik sangrai tradisional bersama ahli.',
            'image' => 'activities/kopi.jpg',
            'status' => 'active',
        ]);

        Activity::create([
            'name' => 'Arsip Kegiatan Nonaktif',
            'type' => 'special',
            'start_date' => '2026-09-05',
            'end_date' => '2026-09-06',
            'time' => '09:00 - 15:00 WIB',
            'contact' => '+62 812-1111-3333',
            'description' => 'Sesi sangrai yang sudah ditutup.',
            'image' => 'activities/arsip.jpg',
            'status' => 'inactive',
        ]);

        $this->get(route('activities.index', ['search' => 'sangrai']))
            ->assertOk()
            ->assertSee('Workshop Kopi Nusantara')
            ->assertDontSee('Arsip Kegiatan Nonaktif');
    }

    public function test_updating_another_account_password_deletes_their_active_sessions(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $staff = User::factory()->create(['role' => 'staff', 'username' => 'staff_uji']);

        DB::table('sessions')->insert([
            [
                'id' => 'session-staff-1',
                'user_id' => $staff->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'PHPUnit',
                'payload' => base64_encode('test'),
                'last_activity' => time(),
            ],
            [
                'id' => 'session-owner-1',
                'user_id' => $owner->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'PHPUnit',
                'payload' => base64_encode('test'),
                'last_activity' => time(),
            ],
        ]);

        // Updating profile fields without password change keeps active session
        $this->actingAs($owner)->put(route('admin.accounts.update', $staff), [
            'full_name' => 'Staff Nama Baru',
            'username' => 'staff_uji',
            'role' => 'staff',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.accounts.index'));

        $this->assertDatabaseHas('sessions', ['id' => 'session-staff-1', 'user_id' => $staff->id]);

        // Resetting password revokes all active sessions for that staff account only
        $this->actingAs($owner)->put(route('admin.accounts.update', $staff), [
            'full_name' => 'Staff Nama Baru',
            'username' => 'staff_uji',
            'role' => 'staff',
            'password' => 'newsecure123',
            'password_confirmation' => 'newsecure123',
        ])->assertRedirect(route('admin.accounts.index'));

        $this->assertDatabaseMissing('sessions', ['user_id' => $staff->id]);
        $this->assertDatabaseHas('sessions', ['id' => 'session-owner-1', 'user_id' => $owner->id]);
    }
}
