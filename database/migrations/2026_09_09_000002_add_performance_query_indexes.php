<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carousels', fn (Blueprint $table) => $table->index(['is_active', 'sort_order'], 'carousels_active_sort_index'));
        Schema::table('activities', fn (Blueprint $table) => $table->index(['status', 'type', 'deleted_at', 'created_at'], 'activities_public_list_index'));
        Schema::table('collections', function (Blueprint $table) {
            $table->index(['category_id', 'deleted_at', 'created_at'], 'collections_category_list_index');
            $table->index(['deleted_at', 'view_count'], 'collections_popular_list_index');
        });
        Schema::table('news', fn (Blueprint $table) => $table->index(['deleted_at', 'created_at'], 'news_public_list_index'));
        Schema::table('news_images', fn (Blueprint $table) => $table->unique(['news_id', 'position'], 'news_images_news_position_unique'));
        Schema::table('profile_histories', fn (Blueprint $table) => $table->index('year'));
        Schema::table('org_members', fn (Blueprint $table) => $table->index(['is_staff', 'position_number'], 'org_members_display_index'));
        Schema::table('profile_achievements', fn (Blueprint $table) => $table->index('year'));
        Schema::table('audit_logs', fn (Blueprint $table) => $table->index(['action', 'created_at'], 'audit_logs_action_created_index'));
    }

    public function down(): void
    {
        Schema::table('carousels', fn (Blueprint $table) => $table->dropIndex('carousels_active_sort_index'));
        Schema::table('activities', fn (Blueprint $table) => $table->dropIndex('activities_public_list_index'));
        Schema::table('collections', function (Blueprint $table) {
            $table->dropIndex('collections_category_list_index');
            $table->dropIndex('collections_popular_list_index');
        });
        Schema::table('news', fn (Blueprint $table) => $table->dropIndex('news_public_list_index'));
        Schema::table('news_images', fn (Blueprint $table) => $table->dropUnique('news_images_news_position_unique'));
        Schema::table('profile_histories', fn (Blueprint $table) => $table->dropIndex(['year']));
        Schema::table('org_members', fn (Blueprint $table) => $table->dropIndex('org_members_display_index'));
        Schema::table('profile_achievements', fn (Blueprint $table) => $table->dropIndex(['year']));
        Schema::table('audit_logs', fn (Blueprint $table) => $table->dropIndex('audit_logs_action_created_index'));
    }
};
