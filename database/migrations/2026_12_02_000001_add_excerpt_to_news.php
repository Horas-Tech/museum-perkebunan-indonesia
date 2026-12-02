<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('news', 'excerpt')) {
            Schema::table('news', function (Blueprint $table) {
                $table->string('excerpt', 512)->nullable();
            });
        }

        DB::table('news')->whereNull('excerpt')->select('id', 'content')->eachById(function ($news) {
            DB::table('news')->where('id', $news->id)->whereNull('excerpt')->update([
                'excerpt' => Str::limit(strip_tags($news->content), 350),
            ]);
        }, 100);
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn('excerpt');
        });
    }
};
