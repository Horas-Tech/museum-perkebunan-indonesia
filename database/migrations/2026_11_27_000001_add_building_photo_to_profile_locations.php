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
        Schema::table('profile_locations', function (Blueprint $table) {
            $table->string('building_photo', 32)->nullable();
        });

        DB::table('profile_locations')
            ->whereNull('building_photo')
            ->get(['id', 'name'])
            ->each(function (object $location): void {
                $slug = Str::slug((string) $location->name);
                if (in_array($slug, ['musperin-1', 'musperin-2'], true)) {
                    DB::table('profile_locations')
                        ->where('id', $location->id)
                        ->update(['building_photo' => $slug]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('profile_locations', function (Blueprint $table) {
            $table->dropColumn('building_photo');
        });
    }
};
