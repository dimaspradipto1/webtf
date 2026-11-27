<?php

namespace App\Models;

use App\Providers\AppServiceProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Gallery extends Model
{
    protected $table = 'galleries';

    protected static bool $columnsEnsured = false;

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'deskripsi',
        'url',
        'galeri_foto',
    ];

    protected $casts = [
        'galeri_foto' => 'array',
    ];

    public static function ensureColumns(): void
    {
        if (static::$columnsEnsured) {
            return;
        }
        static::$columnsEnsured = true;

        try {
            if (Schema::hasTable('galleries') && !Schema::hasColumn('galleries', 'galeri_foto')) {
                Schema::table('galleries', function (Blueprint $table) {
                    $table->json('galeri_foto')->nullable()->after('url');
                });
            }
        } catch (\Throwable $e) {
            // Abaikan bila user DB hosting tidak memiliki izin DDL
        }
    }

    /**
     * Boot model events to auto-generate slug and notify live update.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function (Gallery $gallery) {
            static::ensureColumns();

            if (empty($gallery->slug) || $gallery->isDirty('judul')) {
                $baseSlug = Str::slug($gallery->judul ?: 'post-galeri') ?: 'post-galeri';
                $slug = $baseSlug;
                $count = 2;

                while (static::where('slug', $slug)->where('id', '!=', $gallery->id ?? 0)->exists()) {
                    $slug = $baseSlug . '-' . $count;
                    $count++;
                }

                $gallery->slug = $slug;
            }
        });

        static::saved(fn () => AppServiceProvider::recordContentUpdate());
        static::deleted(fn () => AppServiceProvider::recordContentUpdate());
    }

    /**
     * Seluruh path foto dalam post galeri ini (foto sampul + foto tambahan).
     */
    public function getAllFotoPathsAttribute(): array
    {
        $paths = [];
        if (!empty($this->url) && is_string($this->url)) {
            $paths[] = $this->url;
        }
        if (is_array($this->galeri_foto)) {
            foreach ($this->galeri_foto as $p) {
                if (is_string($p) && trim($p) !== '' && !in_array($p, $paths, true)) {
                    $paths[] = $p;
                }
            }
        }

        return $paths;
    }

    /**
     * Seluruh URL foto publik untuk ditampilkan pada post galeri.
     */
    public function getAllFotoUrlsAttribute(): array
    {
        return array_values(array_filter(array_map(function (string $path) {
            if (Str::startsWith($path, ['http://', 'https://'])) {
                return $path;
            }
            if (Storage::disk('public')->exists($path) || file_exists(public_path('storage/' . $path))) {
                return asset('storage/' . $path);
            }
            if (file_exists(public_path($path))) {
                return asset($path);
            }

            return asset('storage/' . $path);
        }, $this->all_foto_paths)));
    }

    /**
     * URL foto sampul (thumbnail post galeri).
     */
    public function getCoverUrlAttribute(): ?string
    {
        $urls = $this->all_foto_urls;

        return $urls[0] ?? null;
    }

    /**
     * Label kategori yang rapi untuk tampilan kartu post & halaman detail.
     */
    public function getKategoriLabelAttribute(): string
    {
        $kat = trim((string) ($this->kategori ?: 'kegiatan-prodi'));
        $lower = strtolower($kat);

        if (in_array($lower, ['universitas', 'humas', ''], true)) {
            return 'Kegiatan Prodi & Akademik';
        }

        try {
            if (Schema::hasTable('categories')) {
                $found = Category::where('type', 'galeri')
                    ->where(function ($q) use ($kat, $lower) {
                        $q->where('slug', $lower)->orWhere('name', $kat);
                    })
                    ->value('name');
                if (!empty($found)) {
                    return $found;
                }
            }
        } catch (\Throwable $e) {
            // Fallback ke format judul otomatis
        }

        return ucwords(str_replace(['-', '_'], ' ', $kat));
    }
}
