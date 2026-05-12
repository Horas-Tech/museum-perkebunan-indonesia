<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add missing performance indexes and soft deletes.
     */
    public function up(): void
    {
        // Critical: news.slug is used for every public news page lookup
        Schema::table('news', function (Blueprint $table) {
            $table->index('slug');
            $table->softDeletes();
        });

        // collections.category_id used for category filtering
        Schema::table('collections', function (Blueprint $table) {
            $table->index('category_id');
            $table->softDeletes();
        });

        // activities: soft deletes for data recovery
        Schema::table('activities', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropIndex(['slug']);
            $table->dropSoftDeletes();
        });

        Schema::table('collections', function (Blueprint $table) {
            $table->dropIndex(['category_id']);
            $table->dropSoftDeletes();
        });

        Schema::table('activities', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
