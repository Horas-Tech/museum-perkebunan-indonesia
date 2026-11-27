<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Collection;
use App\Models\News;
use App\Models\NewsImage;
use App\Models\OrgMember;
use App\Models\ProfileAchievement;
use App\Models\ProfileHistory;
use App\Models\ProfileHistoryImage;
use App\Models\ProfileLocation;
use App\Models\ProfilePartner;
use App\Models\ProfileVisionMission;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImportantFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_create_update_and_soft_delete_news_with_images_tags_and_subsections(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->post(route('admin.news.store'), [
            'title' => 'Berita Pembukaan Pameran Teh',
            'author' => 'Tim Kurator',
            'quote' => 'Jejak aroma teh dari kebun bersejarah.',
            'content' => "Paragraf pembuka pameran teh.\n\nParagraf kedua sejarah teh.",
            'tags' => 'Sejarah, Teh Nusantara',
            'image_1' => UploadedFile::fake()->image('hero.jpg'),
            'image_2' => UploadedFile::fake()->image('galeri.jpg'),
            'subsections' => [
                [
                    'title' => 'Koleksi Unggulan',
                    'content' => 'Alat pengolahan daun teh abad ke-20.',
                ],
                [
                    'title' => 'Jadwal Kunjungan',
                    'content' => 'Terbuka setiap Selasa hingga Minggu.',
                ],
            ],
        ])->assertRedirect(route('admin.news.index'));

        $news = News::where('title', 'Berita Pembukaan Pameran Teh')->firstOrFail();
        $this->assertSame(2, $news->images()->count());
        $this->assertSame(['Sejarah', 'Teh Nusantara'], $news->tags()->orderBy('name')->pluck('name')->all());
        $this->assertSame(2, $news->subsections()->count());

        $this->get(route('news.show', $news->slug))
            ->assertOk()
            ->assertSee('Berita Pembukaan Pameran Teh')
            ->assertSee('Koleksi Unggulan')
            ->assertSee('Jejak aroma teh dari kebun bersejarah.');

        $secondImage = $news->images()->where('position', 2)->firstOrFail();

        $this->actingAs($owner)->put(route('admin.news.update', $news), [
            'title' => 'Berita Pembukaan Pameran Teh Diperbarui',
            'author' => 'Tim Kurator Musperin',
            'quote' => 'Kutipan pameran terbaru.',
            'content' => 'Konten utama yang telah diperbarui.',
            'tags' => 'Konservasi',
            'delete_image_ids' => [$secondImage->id],
            'subsections' => [
                [
                    'title' => 'Catatan Kuratorial',
                    'content' => 'Pembaruan informasi artefak teh.',
                ],
            ],
        ])->assertRedirect(route('admin.news.index'));

        $news->refresh();
        $this->assertSame('Berita Pembukaan Pameran Teh Diperbarui', $news->title);
        $this->assertSame(1, $news->images()->count());
        $this->assertNotNull($news->images()->where('position', 1)->first());
        $this->assertSame(['Konservasi'], $news->tags()->pluck('name')->all());
        $this->assertSame(['Catatan Kuratorial'], $news->subsections()->pluck('title')->all());

        $this->actingAs($owner)
            ->delete(route('admin.news.destroy', $news))
            ->assertRedirect(route('admin.news.index'));

        $this->assertSoftDeleted('news', ['id' => $news->id]);
    }

    public function test_owner_can_manage_all_seven_profile_subfeatures_and_reject_unsafe_map_embed(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);
        $profileUrl = route('admin.profile.index');

        // 1. Sejarah (termasuk tahun sebelum 1901)
        $this->actingAs($owner)->from($profileUrl)->post(route('admin.profile.history.store'), [
            'year' => 1863,
            'title' => 'Awal Perkebunan Deli',
            'description' => 'Pembukaan kebun tembakau pertama di tanah Deli.',
        ])->assertRedirect($profileUrl);

        $history = ProfileHistory::where('year', 1863)->firstOrFail();
        $this->actingAs($owner)->from($profileUrl)->put(route('admin.profile.history.update', $history), [
            'year' => 1863,
            'title' => 'Awal Perkebunan Tembakau Deli',
            'description' => 'Deskripsi sejarah yang diperbarui.',
        ])->assertRedirect($profileUrl);
        $this->assertSame('Awal Perkebunan Tembakau Deli', $history->fresh()->title);

        $this->actingAs($owner)->from($profileUrl)->delete(route('admin.profile.history.destroy', $history))
            ->assertRedirect($profileUrl);
        $this->assertDatabaseMissing('profile_histories', ['id' => $history->id]);

        // 2. Foto Sejarah
        $this->actingAs($owner)->from($profileUrl)->post(route('admin.profile.history-image.store'), [
            'image' => UploadedFile::fake()->image('arsip.jpg'),
            'caption' => 'Gedung AVROS 1920',
        ])->assertRedirect($profileUrl);

        $historyImage = ProfileHistoryImage::where('caption', 'Gedung AVROS 1920')->firstOrFail();
        $this->actingAs($owner)->from($profileUrl)->put(route('admin.profile.history-image.update', $historyImage), [
            'caption' => 'Gedung AVROS Tahun 1920',
        ])->assertRedirect($profileUrl);
        $this->assertSame('Gedung AVROS Tahun 1920', $historyImage->fresh()->caption);

        $this->actingAs($owner)->from($profileUrl)->delete(route('admin.profile.history-image.destroy', $historyImage))
            ->assertRedirect($profileUrl);
        $this->assertDatabaseMissing('profile_history_images', ['id' => $historyImage->id]);

        // 3. Visi & Misi
        $this->actingAs($owner)->from($profileUrl)->put(route('admin.profile.vision.update'), [
            'vision' => 'Menjadi pusat edukasi perkebunan terbaik.',
            'missions' => [
                'Melestarikan artefak perkebunan.',
                'Mengedukasi generasi muda.',
            ],
        ])->assertRedirect($profileUrl);

        $visionMission = ProfileVisionMission::firstOrFail();
        $this->assertSame('Menjadi pusat edukasi perkebunan terbaik.', $visionMission->vision);
        $this->assertCount(2, $visionMission->missions);

        // 4. Struktur Organisasi (Pimpinan & Divisi Staf)
        $this->actingAs($owner)->from($profileUrl)->post(route('admin.profile.org.store'), [
            'is_staff' => 0,
            'name' => 'Dr. Hendra Wijaya',
            'position_title' => 'Kepala Museum',
            'position_number' => 1,
            'photo' => UploadedFile::fake()->image('kepala.jpg'),
        ])->assertRedirect($profileUrl);

        $leader = OrgMember::where('name', 'Dr. Hendra Wijaya')->firstOrFail();

        $this->actingAs($owner)->from($profileUrl)->post(route('admin.profile.org.store'), [
            'is_staff' => 1,
            'staff_division' => 'Edukasi & Konservasi',
            'staff_count' => 6,
            'details' => 'Tim pemandu dan konservator koleksi',
        ])->assertRedirect($profileUrl);

        $staffDivision = OrgMember::where('staff_division', 'Edukasi & Konservasi')->firstOrFail();
        $this->assertTrue($staffDivision->is_staff);
        $this->assertSame('Tim Edukasi & Konservasi', $staffDivision->position_title);

        $this->actingAs($owner)->from($profileUrl)->put(route('admin.profile.org.update', $leader), [
            'is_staff' => 0,
            'name' => 'Dr. Hendra Wijaya',
            'position_title' => 'Direktur Eksekutif',
            'position_number' => 1,
        ])->assertRedirect($profileUrl);
        $this->assertSame('Direktur Eksekutif', $leader->fresh()->position_title);

        $this->actingAs($owner)->from($profileUrl)->delete(route('admin.profile.org.destroy', $leader))
            ->assertRedirect($profileUrl);
        $this->actingAs($owner)->from($profileUrl)->delete(route('admin.profile.org.destroy', $staffDivision))
            ->assertRedirect($profileUrl);
        $this->assertSame(0, OrgMember::count());

        // 5. Lokasi & Penolakan XSS pada map_embed
        $this->actingAs($owner)->from($profileUrl)->post(route('admin.profile.location.store'), [
            'name' => 'Musperin Medan',
            'address' => 'Jl. Brigjen Katamso No. 53, Medan',
            'operating_hours' => '08:00 - 16:00 WIB',
            'phone' => '+62 61-123456',
            'map_embed' => '<script>alert(1)</script>',
        ])->assertRedirect($profileUrl)->assertSessionHasErrors('map_embed');

        $this->actingAs($owner)->from($profileUrl)->post(route('admin.profile.location.store'), [
            'name' => 'Musperin Medan',
            'address' => 'Jl. Brigjen Katamso No. 53, Medan',
            'operating_hours' => '08:00 - 16:00 WIB',
            'phone' => '+62 61-123456',
            'map_embed' => '<iframe src="javascript:alert(1)"></iframe>',
        ])->assertRedirect($profileUrl)->assertSessionHasErrors('map_embed');

        $this->assertSame(0, ProfileLocation::count());

        $this->actingAs($owner)->from($profileUrl)->post(route('admin.profile.location.store'), [
            'name' => 'Musperin Medan',
            'address' => 'Jl. Brigjen Katamso No. 53, Medan',
            'operating_hours' => '08:00 - 16:00 WIB',
            'phone' => '+62 61-123456',
            'facilities' => ['Parkir Luas', '', ' Perpustakaan '],
            'map_embed' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12" width="600" height="450"></iframe>',
        ])->assertRedirect($profileUrl)->assertSessionHasNoErrors();

        $location = ProfileLocation::where('name', 'Musperin Medan')->firstOrFail();
        $this->assertSame('https://www.google.com/maps/embed?pb=!1m18!1m12', $location->map_embed);
        $this->assertSame(['Parkir Luas', 'Perpustakaan'], $location->facilities);

        $this->actingAs($owner)->from($profileUrl)->put(route('admin.profile.location.update', $location), [
            'name' => 'Musperin Kampus Medan',
            'address' => 'Jl. Brigjen Katamso No. 53, Medan',
            'operating_hours' => '09:00 - 17:00 WIB',
            'phone' => '+62 61-654321',
            'facilities' => ['Ruang Audio Visual'],
            'map_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12',
        ])->assertRedirect($profileUrl);
        $this->assertSame('Musperin Kampus Medan', $location->fresh()->name);

        $this->actingAs($owner)->from($profileUrl)->delete(route('admin.profile.location.destroy', $location))
            ->assertRedirect($profileUrl);
        $this->assertDatabaseMissing('profile_locations', ['id' => $location->id]);

        // 6. Pencapaian
        $this->actingAs($owner)->from($profileUrl)->post(route('admin.profile.achievement.store'), [
            'year' => 2024,
            'title' => 'Museum Terbaik Nasional',
            'description' => 'Penghargaan pelestarian cagar budaya perkebunan.',
            'category' => 'Nasional',
            'image' => UploadedFile::fake()->image('award.jpg'),
        ])->assertRedirect($profileUrl);

        $achievement = ProfileAchievement::where('title', 'Museum Terbaik Nasional')->firstOrFail();
        $this->actingAs($owner)->from($profileUrl)->put(route('admin.profile.achievement.update', $achievement), [
            'year' => 2024,
            'title' => 'Anugerah Museum Perkebunan',
            'description' => 'Penghargaan pelestarian cagar budaya perkebunan.',
            'category' => 'Nasional',
        ])->assertRedirect($profileUrl);
        $this->assertSame('Anugerah Museum Perkebunan', $achievement->fresh()->title);

        $this->actingAs($owner)->from($profileUrl)->delete(route('admin.profile.achievement.destroy', $achievement))
            ->assertRedirect($profileUrl);
        $this->assertDatabaseMissing('profile_achievements', ['id' => $achievement->id]);

        // 7. Partner / Mitra
        $this->actingAs($owner)->from($profileUrl)->post(route('admin.profile.partner.store'), [
            'name' => 'PT Perkebunan Nusantara',
            'logo' => UploadedFile::fake()->image('ptpn.png'),
        ])->assertRedirect($profileUrl);

        $partner = ProfilePartner::where('name', 'PT Perkebunan Nusantara')->firstOrFail();
        $this->actingAs($owner)->from($profileUrl)->put(route('admin.profile.partner.update', $partner), [
            'name' => 'PTPN IV Regional 1',
        ])->assertRedirect($profileUrl);
        $this->assertSame('PTPN IV Regional 1', $partner->fresh()->name);

        $this->actingAs($owner)->from($profileUrl)->delete(route('admin.profile.partner.destroy', $partner))
            ->assertRedirect($profileUrl);
        $this->assertDatabaseMissing('profile_partners', ['id' => $partner->id]);
    }

    public function test_admin_cannot_modify_peer_admin_or_owner_and_last_owner_is_protected(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'username' => 'owner_utama']);
        $adminA = User::factory()->create(['role' => 'admin', 'username' => 'admin_satu']);
        $adminB = User::factory()->create(['role' => 'admin', 'username' => 'admin_dua']);

        // Admin cannot see owner in account list
        $this->actingAs($adminA)
            ->get(route('admin.accounts.index'))
            ->assertOk()
            ->assertSee('admin_dua')
            ->assertDontSee('owner_utama');

        // Admin cannot edit, update, or delete peer admin
        $this->actingAs($adminA)->get(route('admin.accounts.edit', $adminB))->assertForbidden();
        $this->actingAs($adminA)->put(route('admin.accounts.update', $adminB), [
            'full_name' => 'Diubah Paksa',
            'username' => 'admin_dua',
            'role' => 'staff',
        ])->assertForbidden();
        $this->actingAs($adminA)->delete(route('admin.accounts.destroy', $adminB))->assertForbidden();
        $this->assertSame('admin', $adminB->fresh()->role);

        // Admin cannot edit, update, or delete owner
        $this->actingAs($adminA)->get(route('admin.accounts.edit', $owner))->assertForbidden();
        $this->actingAs($adminA)->put(route('admin.accounts.update', $owner), [
            'full_name' => 'Diubah Paksa',
            'username' => 'owner_utama',
            'role' => 'admin',
        ])->assertForbidden();
        $this->actingAs($adminA)->delete(route('admin.accounts.destroy', $owner))->assertForbidden();

        // Sole owner cannot demote or delete self
        $this->actingAs($owner)
            ->from(route('admin.accounts.edit', $owner))
            ->put(route('admin.accounts.update', $owner), [
                'full_name' => $owner->full_name,
                'username' => $owner->username,
                'role' => 'admin',
            ])
            ->assertRedirect(route('admin.accounts.edit', $owner))
            ->assertSessionHas('error');
        $this->assertSame('owner', $owner->fresh()->role);

        $this->actingAs($owner)
            ->from(route('admin.accounts.index'))
            ->delete(route('admin.accounts.destroy', $owner))
            ->assertRedirect(route('admin.accounts.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $owner->id, 'role' => 'owner']);
    }

    public function test_audit_observer_excludes_sensitive_hashes_and_ignores_counter_increments(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->post(route('admin.accounts.store'), [
            'full_name' => 'Staf Uji Audit',
            'username' => 'staf_audit',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'staff',
        ])->assertRedirect(route('admin.accounts.index'));

        $staff = User::where('username', 'staf_audit')->firstOrFail();

        $createdLog = AuditLog::where('target_type', User::class)
            ->where('target_id', $staff->id)
            ->where('action', 'created')
            ->firstOrFail();

        $this->assertArrayNotHasKey('password', $createdLog->new_values ?? []);
        $this->assertArrayNotHasKey('remember_token', $createdLog->new_values ?? []);

        $this->actingAs($owner)->put(route('admin.accounts.update', $staff), [
            'full_name' => 'Staf Uji Audit Baru',
            'username' => 'staf_audit',
            'password' => 'rahasiaBaru456',
            'password_confirmation' => 'rahasiaBaru456',
            'role' => 'staff',
        ])->assertRedirect(route('admin.accounts.index'));

        $updatedLog = AuditLog::where('target_type', User::class)
            ->where('target_id', $staff->id)
            ->where('action', 'updated')
            ->latest('id')
            ->firstOrFail();

        $this->assertSame('Staf Uji Audit Baru', $updatedLog->new_values['full_name'] ?? null);
        $this->assertArrayNotHasKey('password', $updatedLog->old_values ?? []);
        $this->assertArrayNotHasKey('password', $updatedLog->new_values ?? []);
        $this->assertArrayNotHasKey('remember_token', $updatedLog->old_values ?? []);
        $this->assertArrayNotHasKey('remember_token', $updatedLog->new_values ?? []);

        // Prepare public content while authenticated, then clear prior creation logs
        $collection = Collection::create([
            'name' => 'Artefak Timbangan Karet',
            'description' => 'Timbangan karet era kolonial.',
            'image' => 'collections/timbangan.jpg',
        ]);

        $news = News::create([
            'title' => 'Berita Uji Counter',
            'slug' => 'berita-uji-counter',
            'author' => 'Redaksi',
            'content' => 'Isi berita untuk uji view dan share count.',
        ]);
        NewsImage::create([
            'news_id' => $news->id,
            'image' => 'news/uji.jpg',
            'position' => 1,
        ]);

        AuditLog::query()->delete();

        $this->actingAs($owner)->get(route('collections.show', $collection->id))->assertOk();
        $this->actingAs($owner)->get(route('news.show', $news->slug))->assertOk();
        $this->actingAs($owner)->postJson(route('news.share', $news->slug))->assertOk();

        $this->assertSame(1, (int) $collection->fresh()->view_count);
        $this->assertSame(1, (int) $news->fresh()->view_count);
        $this->assertSame(1, (int) $news->fresh()->share_count);
        $this->assertSame(0, AuditLog::where('action', 'updated')->count());
    }

    public function test_prune_old_data_command_deletes_expired_visitors_and_audit_logs_only(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $oldVisitor = Visitor::create([
            'session_id' => 'old-visitor-session',
            'ip_address' => '127.0.0.1',
            'visited_date' => now()->subDays(95)->toDateString(),
            'visited_hour' => 9,
        ]);

        $recentVisitor = Visitor::create([
            'session_id' => 'recent-visitor-session',
            'ip_address' => '127.0.0.1',
            'visited_date' => now()->subDays(10)->toDateString(),
            'visited_hour' => 11,
        ]);

        $oldAudit = AuditLog::create([
            'user_id' => $owner->id,
            'action' => 'created',
            'target_type' => Collection::class,
            'target_id' => 1,
            'description' => 'Log lama lebih dari setahun',
        ]);
        DB::table('audit_logs')->where('id', $oldAudit->id)->update([
            'created_at' => now()->subDays(370),
            'updated_at' => now()->subDays(370),
        ]);

        $recentAudit = AuditLog::create([
            'user_id' => $owner->id,
            'action' => 'updated',
            'target_type' => Collection::class,
            'target_id' => 1,
            'description' => 'Log baru bulan ini',
        ]);
        DB::table('audit_logs')->where('id', $recentAudit->id)->update([
            'created_at' => now()->subDays(30),
            'updated_at' => now()->subDays(30),
        ]);

        $this->artisan('app:prune-old-data')->assertSuccessful();

        $this->assertDatabaseMissing('visitors', ['id' => $oldVisitor->id]);
        $this->assertDatabaseHas('visitors', ['id' => $recentVisitor->id]);
        $this->assertDatabaseMissing('audit_logs', ['id' => $oldAudit->id]);
        $this->assertDatabaseHas('audit_logs', ['id' => $recentAudit->id]);
    }
}
