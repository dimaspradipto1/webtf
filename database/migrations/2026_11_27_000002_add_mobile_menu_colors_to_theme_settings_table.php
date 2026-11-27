<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('theme_settings')) {
            Schema::table('theme_settings', function (Blueprint $table) {
                $cols = [
                    'mobile_panel_bg_color' => '#f9dc4b',
                    'mobile_panel_border_color' => '#000000',
                    'mobile_item_bg_color' => '#ffffff',
                    'mobile_item_text_color' => '#000000',
                    'mobile_active_bg_color' => '#000000',
                    'mobile_active_text_color' => '#ffffff',
                    'mobile_dropdown_bg_color' => '#ffffff',
                    'mobile_dropdown_text_color' => '#000000',
                    'mobile_hamburger_bg_color' => '#ffffff',
                    'mobile_hamburger_icon_color' => '#000000',
                ];

                foreach ($cols as $col => $default) {
                    if (!Schema::hasColumn('theme_settings', $col)) {
                        $table->string($col, 30)->nullable()->default($default);
                    }
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('theme_settings')) {
            Schema::table('theme_settings', function (Blueprint $table) {
                $cols = [
                    'mobile_panel_bg_color',
                    'mobile_panel_border_color',
                    'mobile_item_bg_color',
                    'mobile_item_text_color',
                    'mobile_active_bg_color',
                    'mobile_active_text_color',
                    'mobile_dropdown_bg_color',
                    'mobile_dropdown_text_color',
                    'mobile_hamburger_bg_color',
                    'mobile_hamburger_icon_color',
                ];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('theme_settings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
