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
            if (! Schema::hasColumn('item_masters', 'new_arrival_product')) {
                $table->boolean('new_arrival_product')->default(false)->after('featured_product');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('item_masters', function (Blueprint $table) {
            if (Schema::hasColumn('item_masters', 'new_arrival_product')) {
                $table->dropColumn('new_arrival_product');
            }
        });
    }
};
