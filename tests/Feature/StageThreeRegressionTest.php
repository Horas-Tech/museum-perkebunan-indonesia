<?php

namespace Tests\Feature;

use App\Models\Carousel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StageThreeRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_toggle_banners_and_inactive_items_do_not_fill_active_slots(): void
    {
        Storage::fake('public');
        $active = Carousel::create(['image' => 'carousels/active.jpg', 'is_active' => true, 'sort_order' => 1]);
        $inactive = Carousel::create(['image' => 'carousels/inactive.jpg', 'is_active' => false, 'sort_order' => 2]);
        Carousel::create(['image' => 'carousels/archive.jpg', 'is_active' => false, 'sort_order' => 3]);
        $index = route('admin.carousels.index');
        $toggle = route('admin.carousels.toggle', $inactive);
        $this->actingAs(User::factory()->create(['role' => 'owner']))->get($index)->assertOk()
            ->assertSee('1 / 3 BANNER AKTIF')->assertSee('Nonaktif')->assertSee('Unggah Banner')
            ->assertSee('action="' . $toggle . '"', false)->assertSee('name="_method" value="PATCH"', false);

        $this->get(route('home'))->assertOk()->assertDontSee('carousels/inactive.jpg');
        $this->from($index)->patch($toggle)->assertRedirect($index);
        $this->assertTrue($inactive->fresh()->is_active);
        $this->get(route('home'))->assertOk()->assertSee('carousels/inactive.jpg');
        $this->post(route('admin.carousels.store'), ['image' => UploadedFile::fake()->image('new.jpg'), 'sort_order' => 4])
            ->assertRedirect($index);
        $this->assertSame(3, Carousel::where('is_active', true)->count());

        $this->from($index)->patch(route('admin.carousels.toggle', Carousel::where('image', 'carousels/archive.jpg')->sole()))
            ->assertSessionHas('error', 'Maksimal 3 carousel yang aktif.');
        $this->from($index)->patch(route('admin.carousels.toggle', $active))->assertRedirect($index);
        $this->assertSame(2, Carousel::where('is_active', true)->count());
    }
}
