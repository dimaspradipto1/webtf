<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\Sarana;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MultiUploadAndLimitTest extends TestCase
{
    private function getAdmin(): User
    {
        return User::where('roles', 'admin')->first() ?? User::first();
    }

    public function test_sarana_supports_multi_photo_upload_carousel_and_selective_delete(): void
    {
        $admin = $this->getAdmin();
        $nama = 'Lab Multi Foto Uji ' . uniqid();
        $created = null;

        try {
            $img1 = UploadedFile::fake()->image('ruang1.jpg', 800, 600);
            $img2 = UploadedFile::fake()->image('ruang2.jpg', 800, 600);

            $this->actingAs($admin)->post(route('sarana.store'), [
                'icon' => 'bi-pc-display',
                'nama' => $nama,
                'deskripsi' => 'Uji multi upload foto ruangan lab.',
                'foto' => [$img1, $img2],
                'urutan' => 98,
                'is_active' => 1,
            ])->assertRedirect(route('sarana.index'));

            $created = Sarana::where('nama', $nama)->first();
            $this->assertNotNull($created);
            $this->assertCount(2, $created->all_foto_paths);

            // Public detail page shows carousel for multiple photos
            $this->get(route('homepage.fasilitas.detail', $created->slug))
                ->assertStatus(200)
                ->assertSee('id="labPhotoCarousel"', false);

            // Selective delete first photo & keep second
            $firstPath = $created->all_foto_paths[0];
            $secondPath = $created->all_foto_paths[1];

            $this->actingAs($admin)->put(route('sarana.update', $created->id), [
                'icon' => 'bi-pc-display',
                'nama' => $nama,
                'deskripsi' => 'Uji hapus satu foto.',
                'hapus_foto' => [$firstPath],
                'urutan' => 98,
                'is_active' => 1,
            ])->assertRedirect(route('sarana.index'));

            $created->refresh();
            $this->assertCount(1, $created->all_foto_paths);
            $this->assertSame($secondPath, $created->foto);
            $this->assertFalse(Storage::disk('public')->exists($firstPath));
        } finally {
            if ($created) {
                foreach ($created->all_foto_paths as $p) {
                    if (Storage::disk('public')->exists($p)) {
                        Storage::disk('public')->delete($p);
                    }
                }
                $created->delete();
            }
        }
    }

    public function test_gallery_supports_multi_photo_upload(): void
    {
        $admin = $this->getAdmin();
        $judul = 'Dokumentasi Multi Uji ' . uniqid();
        $created = null;

        try {
            $img1 = UploadedFile::fake()->image('gal1.jpg', 640, 480);
            $img2 = UploadedFile::fake()->image('gal2.jpg', 640, 480);

            $this->actingAs($admin)->post(route('gallery.store'), [
                'judul' => $judul,
                'kategori' => 'humas',
                'deskripsi' => '<p>Uji multi upload post galeri.</p>',
                'foto' => [$img1, $img2],
            ])->assertRedirect(route('gallery.index'))
                ->assertSessionHas('success', 'Post galeri berhasil dipublikasikan dengan 2 foto dokumentasi.');

            $created = Gallery::where('judul', $judul)->first();
            $this->assertNotNull($created);
            $this->assertCount(2, $created->all_foto_paths);

            // Homepage & /galeri display the gallery post card
            $this->get(route('homepage'))
                ->assertStatus(200)
                ->assertSee($judul)
                ->assertSee('galeri-post-card', false)
                ->assertSee('Baca Selengkapnya');

            $this->get(route('homepage.galeri'))
                ->assertStatus(200)
                ->assertSee($judul)
                ->assertSee('2 Foto');

            // Detail page displays multi-photo album inside the post
            $this->get(route('homepage.galeri.detail', $created->slug))
                ->assertStatus(200)
                ->assertSee($judul)
                ->assertSee('Galeri Foto dalam Post Ini (2 Foto)');

            // Admin sidebar places Galeri Dokumentasi right below Portal Layanan
            $dashHtml = $this->actingAs($admin)->get(route('gallery.index'))->getContent();
            $posPortal = strpos($dashHtml, '<span>Portal Layanan</span>');
            $posGaleri = strpos($dashHtml, '<span>Galeri Dokumentasi</span>');
            $posPmb = strpos($dashHtml, '<span>PMB</span>');
            $this->assertNotFalse($posPortal);
            $this->assertNotFalse($posGaleri);
            $this->assertGreaterThan($posPortal, $posGaleri);
            if ($posPmb !== false) {
                $this->assertLessThan($posPmb, $posGaleri);
            }
        } finally {
            if ($created) {
                foreach ($created->all_foto_paths as $path) {
                    if ($path && Storage::disk('public')->exists($path)) {
                        Storage::disk('public')->delete($path);
                    }
                }
                $created->delete();
            }
        }
    }

    public function test_dashboard_global_upload_limit_is_20_mb(): void
    {
        $admin = $this->getAdmin();

        $this->actingAs($admin)->get(route('sarana.create'))
            ->assertStatus(200)
            ->assertSee("data-max-mb=\"20\"", false)
            ->assertSee("parseFloat(input.getAttribute('data-max-mb') || '20')", false)
            ->assertSee('Ukuran File Melebihi Ketentuan!')
            ->assertDontSee('2 * 1024 * 1024');
    }

    public function test_oversized_or_invalid_format_upload_returns_clear_warning_error(): void
    {
        $admin = $this->getAdmin();

        // 1. File > 20 MB (21,500 KB) rejected with clear warning message
        $oversized = UploadedFile::fake()->create('DSC04116.JPG', 21500, 'image/jpeg');

        $res = $this->actingAs($admin)
            ->from(route('gallery.create'))
            ->post(route('gallery.store'), [
                'judul' => 'Uji Foto Terlalu Besar',
                'kategori' => 'humas',
                'foto' => [$oversized],
            ]);

        $res->assertRedirect(route('gallery.create'));
        $res->assertSessionHasErrors([
            'foto.0' => 'Peringatan: Ukuran gambar melebihi ketentuan maksimal 20 MB per file.',
        ]);

        // 2. Non-image file (.pdf) rejected with clear format warning message
        $wrongFormat = UploadedFile::fake()->create('dokumen.pdf', 500, 'application/pdf');

        $resFormat = $this->actingAs($admin)
            ->from(route('gallery.create'))
            ->post(route('gallery.store'), [
                'judul' => 'Uji Format Salah',
                'kategori' => 'humas',
                'foto' => [$wrongFormat],
            ]);

        $resFormat->assertRedirect(route('gallery.create'));
        $resFormat->assertSessionHasErrors('foto.0');

        // 3. Simulated PHP-level UPLOAD_ERR_INI_SIZE in $_FILES is intercepted by DecodeSafeContentMiddleware
        $_FILES['foto'] = [
            'name' => ['DSC04116.JPG'],
            'type' => [''],
            'tmp_name' => [''],
            'error' => [UPLOAD_ERR_INI_SIZE],
            'size' => [0],
        ];

        try {
            $resIni = $this->actingAs($admin)
                ->from(route('gallery.create'))
                ->post(route('gallery.store'), [
                    'judul' => 'PKKMB UIS 2023',
                    'kategori' => 'humas',
                ]);

            $resIni->assertRedirect(route('gallery.create'));
            $resIni->assertSessionHas('upload_warning');
            $resIni->assertSessionHasErrors('foto');
        } finally {
            $_FILES = [];
        }
    }
}
