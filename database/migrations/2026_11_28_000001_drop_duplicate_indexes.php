<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Removes indexes that duplicate another index on the same columns:
 * - org_members(is_staff, position_number) also exists as org_members_display_index.
 * - news(slug) is already covered by the news_slug_unique index.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasIndex('org_members', 'org_members_is_staff_position_number_index')) {
            Schema::table('org_members', fn (Blueprint $table) => $table->dropIndex('org_members_is_staff_position_number_index'));
        }

        if (Schema::hasIndex('news', 'news_slug_index')) {
            Schema::table('news', fn (Blueprint $table) => $table->dropIndex('news_slug_index'));
        }
    }

    public function down(): void
    {
        if (!Schema::hasIndex('org_members', 'org_members_is_staff_position_number_index')) {
            Schema::table('org_members', fn (Blueprint $table) => $table->index(['is_staff', 'position_number']));
        }

        if (!Schema::hasIndex('news', 'news_slug_index')) {
            Schema::table('news', fn (Blueprint $table) => $table->index('slug'));
        }
    }
};
