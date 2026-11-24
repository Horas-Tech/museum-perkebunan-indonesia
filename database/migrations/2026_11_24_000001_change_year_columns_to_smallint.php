<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * MySQL's YEAR column type only supports 1901..2155, while museum history
     * and achievements allow years starting from 1800.
     */
    public function up(): void
    {
        Schema::table('profile_histories', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->change();
        });

        Schema::table('profile_achievements', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->change();
        });
    }

    public function down(): void
    {
        Schema::table('profile_histories', function (Blueprint $table) {
            $table->year('year')->change();
        });

        Schema::table('profile_achievements', function (Blueprint $table) {
            $table->year('year')->change();
        });
    }
};
