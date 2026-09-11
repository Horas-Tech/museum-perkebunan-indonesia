<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    public function test_missing_pages_render_the_custom_404_view(): void
    {
        config(['app.debug' => false, 'logging.default' => 'null']);

        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman Tidak Ditemukan');
    }

    public function test_server_errors_render_the_custom_500_view_when_debug_is_disabled(): void
    {
        Route::get('/_testing/server-error', function (): void {
            throw new \RuntimeException('Intentional test exception.');
        });

        config(['app.debug' => false, 'logging.default' => 'null']);

        $this->get('/_testing/server-error')
            ->assertStatus(500)
            ->assertSee('Kesalahan Server');
    }
}
