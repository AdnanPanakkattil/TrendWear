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
        Schema::table('item_variants', function (Blueprint $table) {
            $table->decimal('min_retail_price', 12, 2)->nullable()->after('selling_price');
            $table->decimal('offer_price', 12, 2)->nullable()->after('min_retail_price');
            $table->string('barcode', 100)->nullable()->after('offer_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('item_variants', function (Blueprint $table) {
            $table->dropColumn(['min_retail_price', 'offer_price', 'barcode']);
        });
    }
};
