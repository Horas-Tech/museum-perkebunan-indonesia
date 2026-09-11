<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Collection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_create_update_and_soft_delete_a_collection_with_all_reference_fields(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);

        $response = $this->actingAs($owner)->post(route('admin.collections.store'), [
            'name' => 'Koleksi Uji',
            'category' => 'Kategori Uji',
            'description' => 'Deskripsi koleksi uji.',
            'dimension' => '10cm x 20cm x 30cm',
            'weight' => 1.5,
            'material' => 'Kayu',
            'condition' => 'Baik',
            'history' => 'Riwayat koleksi.',
            'conservation' => 'Perawatan berkala.',
            'image' => UploadedFile::fake()->image('collection.jpg'),
        ]);

        $response->assertRedirect(route('admin.collections.index'));
        $collection = Collection::where('name', 'Koleksi Uji')->firstOrFail();
        $this->assertSame('Kategori Uji', $collection->category->name);
        $this->assertSame('10cm x 20cm x 30cm', $collection->dimension);
        $this->assertSame('Kayu', $collection->material);

        $this->actingAs($owner)->put(route('admin.collections.update', $collection), [
            'name' => 'Koleksi Uji Diperbarui',
            'category' => 'Kategori Baru',
            'description' => 'Deskripsi yang diperbarui.',
            'dimension' => '20cm x 20cm x 20cm',
            'weight' => 2.0,
            'material' => 'Besi',
            'condition' => 'Perlu Perawatan',
            'history' => 'Riwayat yang diperbarui.',
            'conservation' => 'Perawatan baru.',
        ])->assertRedirect(route('admin.collections.index'));

        $collection->refresh();
        $this->assertSame('Koleksi Uji Diperbarui', $collection->name);
        $this->assertSame('Kategori Baru', $collection->category->name);
        $this->assertSame('Besi', $collection->material);

        $this->actingAs($owner)->delete(route('admin.collections.destroy', $collection))
            ->assertRedirect(route('admin.collections.index'));
        $this->assertSoftDeleted('collections', ['id' => $collection->id]);
    }

    public function test_owner_can_create_a_special_activity_with_its_public_details(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->post(route('admin.activities.store'), [
            'name' => 'Kegiatan Uji',
            'type' => 'special',
            'start_date' => '2026-10-10',
            'end_date' => '2026-10-11',
            'time' => '09.00 - 15.00 WIB',
            'price' => '150.000',
            'features_json' => json_encode(['Tur berpemandu', 'Sesi diskusi']),
            'contact' => '+62 811-0000-0000',
            'description' => 'Deskripsi kegiatan uji.',
            'status' => 'active',
            'image' => UploadedFile::fake()->image('activity.jpg'),
        ])->assertRedirect(route('admin.activities.index'));

        $activity = Activity::where('name', 'Kegiatan Uji')->firstOrFail();
        $this->assertSame('special', $activity->type);
        $this->assertSame('09.00 - 15.00 WIB', $activity->time);
        $this->assertSame(['Tur berpemandu', 'Sesi diskusi'], $activity->features);
        $this->assertSame('150000.00', $activity->price);
    }
}
