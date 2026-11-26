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
        if (Schema::hasTable('theme_settings')) {
            Schema::table('theme_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('theme_settings', 'header_logo')) {
                    $table->string('header_logo')->nullable()->after('header_is_sticky');
                }
                if (!Schema::hasColumn('theme_settings', 'header_title')) {
                    $table->string('header_title')->nullable()->default('TEKNIK INFORMATIKA')->after('header_logo');
                }
                if (!Schema::hasColumn('theme_settings', 'header_subtitle')) {
                    $table->string('header_subtitle')->nullable()->default('Fakultas Sains dan Teknologi')->after('header_title');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('theme_settings')) {
            Schema::table('theme_settings', function (Blueprint $table) {
                foreach (['header_logo', 'header_title', 'header_subtitle'] as $col) {
                    if (Schema::hasColumn('theme_settings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
