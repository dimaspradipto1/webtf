<?php

namespace App\Http\Controllers;

use App\DataTables\GalleryDataTable;
use App\Http\Requests\GalleryRequest;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Tampilkan daftar post galeri via DataTables.
     */
    public function index(GalleryDataTable $dataTables)
    {
        Gallery::ensureColumns();

        return $dataTables->render('pages.gallery.index');
    }

    /**
     * Tampilkan form tulis / tambah post galeri.
     */
    public function create(): View
    {
        Gallery::ensureColumns();

        return view('pages.gallery.create');
    }

    /**
     * Simpan 1 Post Galeri baru (mendukung multi-foto dalam satu post seperti Berita/Post).
     */
    public function store(GalleryRequest $request): RedirectResponse
    {
        Gallery::ensureColumns();

        $files = $request->file('foto');
        $files = is_array($files) ? $files : ($files ? [$files] : []);

        $uploadedPaths = [];
        foreach ($files as $file) {
            if ($file && $file->isValid()) {
                $uploadedPaths[] = $file->store('gallery', 'public');
            }
        }

        $judul = trim((string) ($request->judul ?? ''));
        if ($judul === '') {
            $judul = 'Dokumentasi Kegiatan Teknik Informatika';
        }

        $createData = [
            'judul' => $judul,
            'kategori' => $request->kategori ?? 'kegiatan-prodi',
            'deskripsi' => $request->deskripsi,
            'url' => $uploadedPaths[0] ?? null,
        ];

        if (Schema::hasColumn('galleries', 'galeri_foto')) {
            $createData['galeri_foto'] = !empty($uploadedPaths) ? $uploadedPaths : null;
        }

        Gallery::create($createData);

        $count = count($uploadedPaths);
        $msg = $count > 1
            ? "Post galeri berhasil dipublikasikan dengan {$count} foto dokumentasi."
            : 'Post galeri berhasil dipublikasikan.';

        alert()->success('Berhasil!', $msg);

        return redirect()->route('gallery.index')->with('success', $msg);
    }

    /**
     * Tampilkan form edit post galeri.
     */
    public function edit(Gallery $gallery): View
    {
        Gallery::ensureColumns();

        return view('pages.gallery.edit', compact('gallery'));
    }

    /**
     * Update data post galeri (mendukung tambah multi-foto baru & hapus foto tertentu).
     */
    public function update(GalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        Gallery::ensureColumns();

        $currentPaths = $gallery->all_foto_paths;

        // Hapus foto yang dicentang admin
        $toDelete = $request->input('hapus_foto', []);
        if (is_array($toDelete) && !empty($toDelete)) {
            foreach ($toDelete as $delPath) {
                if (in_array($delPath, $currentPaths, true)) {
                    if (Storage::disk('public')->exists($delPath)) {
                        Storage::disk('public')->delete($delPath);
                    }
                    $currentPaths = array_values(array_filter($currentPaths, fn ($p) => $p !== $delPath));
                }
            }
        }

        // Tambah foto-foto baru ke dalam post galeri ini
        if ($request->hasFile('foto')) {
            $files = $request->file('foto');
            $files = is_array($files) ? $files : [$files];

            // Jika form edit lama mengirim 1 file tanpa hapus_foto dan sebelumnya hanya ada 1 foto,
            // tambahkan ke album galeri (atau jadi sampul jika belum ada foto)
            foreach ($files as $file) {
                if ($file && $file->isValid()) {
                    $currentPaths[] = $file->store('gallery', 'public');
                }
            }
        }

        $data = [
            'judul' => trim((string) ($request->judul ?: $gallery->judul ?: 'Dokumentasi Kegiatan Teknik Informatika')),
            'kategori' => $request->kategori ?? 'kegiatan-prodi',
            'deskripsi' => $request->deskripsi,
            'url' => $currentPaths[0] ?? null,
        ];

        if (Schema::hasColumn('galleries', 'galeri_foto')) {
            $data['galeri_foto'] = !empty($currentPaths) ? $currentPaths : null;
        }

        $gallery->update($data);

        alert()->success('Berhasil!', 'Post galeri berhasil diperbarui.');

        return redirect()->route('gallery.index')->with('success', 'Post galeri berhasil diperbarui.');
    }

    /**
     * Hapus post galeri beserta seluruh file fotonya dari storage.
     */
    public function destroy(Gallery $gallery): RedirectResponse
    {
        foreach ($gallery->all_foto_paths as $path) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $gallery->delete();

        alert()->success('Berhasil!', 'Post galeri berhasil dihapus.');

        return redirect()->route('gallery.index')->with('success', 'Post galeri berhasil dihapus.');
    }
}
