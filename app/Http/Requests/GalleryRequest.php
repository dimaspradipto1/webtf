<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GalleryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'judul' => ['nullable', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'hapus_foto' => ['nullable', 'array'],
            'hapus_foto.*' => ['string'],
        ];

        $isArrayFoto = is_array($this->file('foto'));

        if ($this->isMethod('POST')) {
            if ($isArrayFoto) {
                $rules['foto'] = ['required', 'array', 'min:1'];
                $rules['foto.*'] = ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:20480'];
            } else {
                $rules['foto'] = ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:20480'];
            }
        } else {
            if ($isArrayFoto) {
                $rules['foto'] = ['nullable', 'array'];
                $rules['foto.*'] = ['image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:20480'];
            } else {
                $rules['foto'] = ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:20480'];
            }
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'foto.required' => 'Foto wajib diunggah.',
            'foto.image' => 'Peringatan: File yang diunggah harus berupa gambar (JPG, JPEG, PNG, GIF, SVG, atau WEBP).',
            'foto.mimes' => 'Peringatan: Format gambar tidak sesuai ketentuan. Gunakan JPG, JPEG, PNG, GIF, SVG, atau WEBP.',
            'foto.max' => 'Peringatan: Ukuran gambar melebihi ketentuan maksimal 20 MB.',
            'foto.uploaded' => 'Peringatan: Gambar gagal diunggah karena ukuran file melebihi batas ketentuan (Maks. 20 MB).',
            'foto.*.required' => 'Foto wajib diunggah.',
            'foto.*.image' => 'Peringatan: Setiap file yang diunggah harus berupa gambar (JPG, JPEG, PNG, GIF, SVG, atau WEBP).',
            'foto.*.mimes' => 'Peringatan: Format gambar tidak sesuai ketentuan. Gunakan JPG, JPEG, PNG, GIF, SVG, atau WEBP.',
            'foto.*.max' => 'Peringatan: Ukuran gambar melebihi ketentuan maksimal 20 MB per file.',
            'foto.*.uploaded' => 'Peringatan: Gambar gagal diunggah karena ukuran file melebihi batas ketentuan (Maks. 20 MB).',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'kategori.required' => 'Kategori galeri wajib dipilih.',
        ];
    }
}
