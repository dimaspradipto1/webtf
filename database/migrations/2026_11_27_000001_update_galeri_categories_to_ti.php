<?php

use App\Models\Category;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('categories')) {
            // Hapus kategori galeri lama berbasis universitas/humas
            DB::table('categories')
                ->where('type', 'galeri')
                ->whereIn('slug', ['universitas', 'humas'])
                ->delete();

            // Pastikan preset kategori galeri Teknik Informatika tersedia
            $order = 1;
            foreach (Category::defaultPresets('galeri') as $item) {
                Category::firstOrCreate(
                    ['type' => 'galeri', 'slug' => $item['slug']],
                    [
                        'name' => $item['name'],
                        'icon' => $item['icon'] ?? null,
                        'color' => $item['color'] ?? null,
                        'order' => $order++,
                        'is_active' => true,
                    ]
                );
            }
        }

        if (Schema::hasTable('galleries') && Schema::hasColumn('galleries', 'kategori')) {
            DB::table('galleries')
                ->whereIn('kategori', ['universitas', 'humas', 'Universitas', 'Humas'])
                ->orWhereNull('kategori')
                ->update(['kategori' => 'kegiatan-prodi']);
        }
    }

    public function down(): void
    {
        // Tidak perlu mengembalikan kategori lama
    }
};
