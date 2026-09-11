<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Persist the reference fields already present in the original admin forms.
     */
    public function up(): void
    {
        Schema::table('collections', function (Blueprint $table) {
            $table->string('dimension')->nullable()->after('description');
            $table->decimal('weight', 8, 1)->nullable()->after('dimension');
            $table->string('material')->nullable()->after('weight');
            $table->string('condition')->nullable()->after('material');
            $table->text('history')->nullable()->after('condition');
            $table->text('conservation')->nullable()->after('history');
        });

        Schema::table('activities', function (Blueprint $table) {
            $table->string('time')->nullable()->after('end_date');
            $table->decimal('price', 12, 2)->nullable()->after('time');
            $table->json('features')->nullable()->after('price');
            $table->string('contact')->nullable()->after('features');
        });
    }

    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn(['time', 'price', 'features', 'contact']);
        });

        Schema::table('collections', function (Blueprint $table) {
            $table->dropColumn(['dimension', 'weight', 'material', 'condition', 'history', 'conservation']);
        });
    }
};
