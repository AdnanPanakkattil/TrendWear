<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('item_masters', function (Blueprint $table) {
            if (! Schema::hasColumn('item_masters', 'weight')) {
                $table->decimal('weight', 8, 2)->nullable()->after('offer_end_date');
            }
            if (! Schema::hasColumn('item_masters', 'length')) {
                $table->decimal('length', 8, 2)->nullable()->after('weight');
            }
            if (! Schema::hasColumn('item_masters', 'width')) {
                $table->decimal('width', 8, 2)->nullable()->after('length');
            }
            if (! Schema::hasColumn('item_masters', 'height')) {
                $table->decimal('height', 8, 2)->nullable()->after('width');
            }
            if (! Schema::hasColumn('item_masters', 'is_return_eligible')) {
                $table->boolean('is_return_eligible')->default(true)->after('height');
            }
            if (! Schema::hasColumn('item_masters', 'return_period_days')) {
                $table->integer('return_period_days')->nullable()->default(7)->after('is_return_eligible');
            }
            if (! Schema::hasColumn('item_masters', 'is_exchange_available')) {
                $table->boolean('is_exchange_available')->default(true)->after('return_period_days');
            }
            if (! Schema::hasColumn('item_masters', 'is_free_shipping')) {
                $table->boolean('is_free_shipping')->default(false)->after('is_exchange_available');
            }

            if (! Schema::hasColumn('item_masters', 'seo_title')) {
                $table->string('seo_title', 255)->nullable()->after('is_free_shipping');
            }
            if (! Schema::hasColumn('item_masters', 'meta_description')) {
                $table->text('meta_description')->nullable()->after('seo_title');
            }
            if (! Schema::hasColumn('item_masters', 'slug')) {
                $table->string('slug', 191)->nullable()->after('meta_description');
            }
            if (! Schema::hasColumn('item_masters', 'search_keywords')) {
                $table->text('search_keywords')->nullable()->after('slug');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('item_masters', function (Blueprint $table) {
            $table->dropColumn([
                'weight',
                'length',
                'width',
                'height',
                'is_return_eligible',
                'return_period_days',
                'is_exchange_available',
                'is_free_shipping',
                'seo_title',
                'meta_description',
                'slug',
                'search_keywords',
            ]);
        });
    }
};
