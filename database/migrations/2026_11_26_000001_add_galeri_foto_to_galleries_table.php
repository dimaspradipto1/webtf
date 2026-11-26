<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('galleries') && !Schema::hasColumn('galleries', 'galeri_foto')) {
            Schema::table('galleries', function (Blueprint $table) {
                $table->json('galeri_foto')->nullable()->after('url');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('galleries') && Schema::hasColumn('galleries', 'galeri_foto')) {
            Schema::table('galleries', function (Blueprint $table) {
                $table->dropColumn('galeri_foto');
            });
        }
    }
};
