<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('media_files')) {
            return;
        }

        DB::table('media_files')
            ->where('mediable_type', 'Modules\\Settings\\Models\\Banner')
            ->update(['mediable_type' => 'Modules\\Marketing\\Models\\Banner']);

        DB::table('media_files')
            ->where('mediable_type', 'Modules\\Settings\\Models\\Carousel')
            ->update(['mediable_type' => 'Modules\\Marketing\\Models\\Carousel']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('media_files')) {
            return;
        }

        DB::table('media_files')
            ->where('mediable_type', 'Modules\\Marketing\\Models\\Banner')
            ->update(['mediable_type' => 'Modules\\Settings\\Models\\Banner']);

        DB::table('media_files')
            ->where('mediable_type', 'Modules\\Marketing\\Models\\Carousel')
            ->update(['mediable_type' => 'Modules\\Settings\\Models\\Carousel']);
    }
};
