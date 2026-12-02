<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Collection;
use App\Models\News;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StageFourRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_queries_limit_card_rows_in_database_and_skip_unused_feed(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            Activity::create(['name' => "Kegiatan {$i}", 'type' => 'permanent', 'status' => 'active', 'description' => 'Isi', 'image' => 'uji.jpg']);
            Collection::create(['name' => "Koleksi {$i}", 'description' => 'Isi', 'image' => 'uji.jpg']);
            News::create(['title' => "Berita {$i}", 'slug' => "berita-{$i}", 'author' => 'Admin', 'content' => 'Isi']);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();
        try {
            $response = $this->get(route('home'))->assertOk();
            $queries = array_column(DB::getQueryLog(), 'query');
        } finally {
            DB::disableQueryLog();
        }

        $this->assertCount(3, $response->viewData('homeActivities'));
        $this->assertCount(4, $response->viewData('homeCollections'));
        $this->assertCount(3, $response->viewData('homeNews'));
        $this->assertSame(5, $response->viewData('totalCollections'));
        $this->assertFalse(Cache::has('public:home:latest'));

        foreach (['activities' => 3, 'collections' => 4, 'news' => 3] as $table => $limit) {
            $cardQueries = array_values(array_filter($queries, function (string $query) use ($table) {
                $sql = str_replace(['"', '`'], '', strtolower($query));
                return str_contains($sql, ' from ' . $table . ' ') && !str_starts_with($sql, 'select count(');
            }));
            $this->assertCount(1, $cardQueries);
            $this->assertStringContainsString('limit ' . $limit, strtolower($cardQueries[0]));
            if ($table === 'news') {
                $this->assertStringContainsString('excerpt', $cardQueries[0]);
                $this->assertStringNotContainsString('content', $cardQueries[0]);
            }
        }
    }

    public function test_public_visits_are_recorded_without_an_ip_column(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.30'])->get(route('home'))->assertOk();

        $this->assertFalse(Schema::hasColumn('visitors', 'ip_address'));
        $visit = Visitor::sole();
        $this->assertSame(today()->toDateString(), $visit->visited_date->toDateString());
        $this->assertNotEmpty($visit->session_id);
    }
}
