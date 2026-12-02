<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Carousel;
use App\Models\Collection;
use App\Models\News;
use App\Models\NewsSubsection;
use App\Models\ProfileHistoryImage;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class StageOneRegressionTest extends TestCase
{
    use RefreshDatabase;

    public static function imageUpdates(): array
    {
        return [
            'collection' => [Collection::class, 'admin.collections.update', 'collections', ['name' => 'Koleksi', 'description' => 'Deskripsi'], ['category' => 'Artefak']],
            'activity' => [Activity::class, 'admin.activities.update', 'activities', ['name' => 'Kegiatan', 'description' => 'Deskripsi', 'type' => 'permanent', 'status' => 'active', 'time' => '09:00', 'contact' => 'Museum'], []],
            'carousel' => [Carousel::class, 'admin.carousels.update', 'carousels', ['sort_order' => 1, 'is_active' => true], []],
            'profile history' => [ProfileHistoryImage::class, 'admin.profile.history-image.update', 'profile', ['caption' => 'Foto sejarah'], []],
        ];
    }

    #[DataProvider('imageUpdates')]
    public function test_failed_image_update_keeps_existing_file_and_cleans_upload(string $model, string $route, string $directory, array $data, array $form): void
    {
        $disk = Storage::fake('public');
        $previous = $directory . '/existing.jpg';
        $disk->put($previous, 'original');
        $disk->put($directory . '/existing.webp', 'variant');
        $record = $model::create($data + ['image' => $previous]);
        $model::updated(function () use ($disk, $previous) {
            $disk->assertExists($previous);
            throw new RuntimeException('Simulasi pembaruan database gagal.');
        });

        $this->actingAs(User::factory()->create(['role' => 'owner']))
            ->put(route($route, $record), $form + $data + ['image' => UploadedFile::fake()->image('replacement.jpg')])
            ->assertServerError();

        $this->assertSame($previous, $record->fresh()->image);
        $this->assertSame([$previous, $directory . '/existing.webp'], $disk->allFiles($directory));
    }

    public function test_news_image_removal_and_replacement_are_rolled_back_together(): void
    {
        $disk = Storage::fake('public');
        $disk->put('news/existing.jpg', 'original');
        $disk->put('news/gallery.jpg', 'gallery');
        $news = News::create(['title' => 'Judul lama', 'slug' => 'judul-lama', 'author' => 'Admin', 'content' => 'Isi']);
        $news->images()->create(['image' => 'news/existing.jpg', 'position' => 1]);
        $gallery = $news->images()->create(['image' => 'news/gallery.jpg', 'position' => 2]);
        $form = [
            'title' => 'Judul baru', 'author' => 'Admin', 'content' => 'Isi', 'tags' => 'Museum',
            'delete_image_ids' => [$gallery->id],
            'image_1' => UploadedFile::fake()->image('replacement.jpg'),
            'subsections' => [['title' => 'Bagian', 'content' => 'Rincian']],
        ];
        $owner = User::factory()->create(['role' => 'owner']);
        $fail = true;
        NewsSubsection::creating(function () use (&$fail, $disk) {
            if ($fail) {
                $disk->assertExists(['news/existing.jpg', 'news/gallery.jpg']);
                throw new RuntimeException('Simulasi transaksi berita gagal.');
            }
        });

        $this->actingAs($owner)->put(route('admin.news.update', $news), $form)->assertServerError();
        $this->assertSame('Judul lama', $news->fresh()->title);
        $this->assertSame(['news/existing.jpg', 'news/gallery.jpg'], $disk->allFiles('news'));

        $fail = false;
        $this->put(route('admin.news.update', $news), $form)->assertRedirect(route('admin.news.index'));
        $this->assertSame('Judul baru', $news->fresh()->title);
        $disk->assertMissing(['news/existing.jpg', 'news/gallery.jpg']);
        $disk->assertExists($news->images()->sole()->image);
    }

    public function test_default_and_demo_seeders_preserve_existing_database_rows_and_media(): void
    {
        $disk = Storage::fake('public');
        $owner = User::factory()->create([
            'username' => config('app.admin_default.username', 'admin'), 'role' => 'owner', 'full_name' => 'Pemilik Lama',
        ])->refresh();
        $this->seed(DatabaseSeeder::class);
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('news', 0);
        $this->assertSame($owner->full_name, $owner->fresh()->full_name);
        $this->assertSame($owner->password, $owner->fresh()->password);

        $this->seed(DemoContentSeeder::class);
        $news = News::where('slug', 'sejarah-panjang-perkebunan-kelapa-sawit-di-indonesia')->sole();
        $news->update(['title' => 'Judul yang diedit admin']);
        $image = $news->images()->firstOrFail();
        $image->update(['caption' => 'Keterangan baru']);
        $news->subsections()->delete();
        $news->tags()->detach();
        $banner = Carousel::where('image', 'carousels/Banner.jpg')->sole();
        $banner->update(['is_active' => false]);
        $disk->put($banner->image, 'gambar pengganti admin');
        $this->seed(DemoContentSeeder::class);

        $this->assertSame('Judul yang diedit admin', $news->fresh()->title);
        $this->assertSame('Keterangan baru', $image->fresh()->caption);
        $this->assertCount(0, $news->subsections);
        $this->assertCount(0, $news->tags);
        $this->assertFalse($banner->fresh()->is_active);
        $this->assertSame('gambar pengganti admin', $disk->get($banner->image));
    }
}
