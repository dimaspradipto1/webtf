@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Edit Foto Galeri</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('gallery.index') }}">Galeri</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-7 col-md-9">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-pencil-square me-2 text-warning"></i>Edit Foto Galeri
                </h5>
            </div>
            <div class="card-body pt-4">

                {{-- Error Summary --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Periksa kembali data Anda:</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Judul (nullable) --}}
                    <div class="mb-3">
                        <label for="judul" class="form-label fw-semibold">
                            Judul
                            <span class="badge bg-secondary fw-normal ms-1" style="font-size:10px">Opsional</span>
                        </label>
                        <input type="text"
                               id="judul"
                               name="judul"
                               class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul', $gallery->judul) }}"
                               placeholder="Masukkan judul foto (opsional)">
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kategori Galeri --}}
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="kategori" class="form-label fw-semibold mb-0">
                                Kategori Galeri <span class="text-danger">*</span>
                            </label>
                            <a href="{{ route('category.index', ['type' => 'galeri']) }}" target="_blank" class="small text-primary text-decoration-none">
                                <i class="bi bi-gear-fill me-1"></i>Kelola Kategori
                            </a>
                        </div>
                        @php
                            $rawKat = $gallery->kategori ?? 'kegiatan-prodi';
                            if (in_array(strtolower($rawKat), ['universitas', 'humas'], true)) {
                                $rawKat = 'kegiatan-prodi';
                            }
                            $selectedKat = old('kategori', $rawKat);
                            $galleryCategories = \App\Models\Category::getOptions('galeri');
                        @endphp
                        <select id="kategori"
                                name="kategori"
                                class="form-select @error('kategori') is-invalid @enderror"
                                required>
                            @foreach($galleryCategories as $item)
                                <option value="{{ $item->slug ?? strtolower($item->name) }}" {{ $selectedKat === ($item->slug ?? strtolower($item->name)) || $selectedKat === $item->name ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Pilih kategori dokumentasi kegiatan Program Studi S1 Teknik Informatika.</div>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deskripsi (nullable) --}}
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-semibold">
                            Deskripsi
                            <span class="badge bg-secondary fw-normal ms-1" style="font-size:10px">Opsional</span>
                        </label>
                        <textarea id="deskripsi"
                                  name="deskripsi"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Deskripsi singkat foto (opsional)">{{ old('deskripsi', $gallery->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Foto saat ini (mendukung multi-foto dalam 1 Post Galeri) --}}
                    @php
                        $existingPaths = $gallery->all_foto_paths;
                        $existingUrls = $gallery->all_foto_urls;
                    @endphp
                    @if (count($existingPaths) > 0)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Foto Dokumentasi Saat Ini ({{ count($existingPaths) }} Foto)</label>
                            <div class="d-flex flex-wrap gap-3">
                                @foreach($existingPaths as $idx => $path)
                                    <div class="border rounded-3 p-2 bg-light text-center" style="width: 135px;">
                                        <img src="{{ $existingUrls[$idx] ?? asset('storage/' . $path) }}"
                                             alt="{{ $gallery->judul ?? 'Foto' }}"
                                             class="w-100 rounded-2 mb-1"
                                             style="height:88px;object-fit:cover;border:1px solid #dee2e6">
                                        @if($idx === 0)
                                            <span class="badge bg-dark text-warning d-block mb-1" style="font-size:10px;">Foto Sampul</span>
                                        @endif
                                        <div class="form-check d-flex justify-content-center align-items-center gap-1 mb-0">
                                            <input class="form-check-input" type="checkbox" name="hapus_foto[]" value="{{ $path }}" id="hapusGalFoto{{ $idx }}">
                                            <label class="form-check-label small text-danger" for="hapusGalFoto{{ $idx }}">Hapus</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Tambah / Ganti Foto (nullable, bisa multi) --}}
                    <div class="mb-4">
                        <label for="foto" class="form-label fw-semibold">
                            Tambah Foto Dokumentasi Baru (Bisa Pilih Lebih dari Satu)
                            <span class="badge bg-secondary fw-normal ms-1" style="font-size:10px">Opsional</span>
                        </label>
                        <input type="file"
                               id="foto"
                               name="foto[]"
                               multiple
                               data-max-mb="20"
                               class="form-control @error('foto') is-invalid @enderror @error('foto.*') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/webp,image/gif,.jpg,.jpeg,.png,.webp,.JPG,.JPEG,.PNG,.WEBP"
                               onchange="previewFoto(this)">
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i>
                            Kosongkan jika tidak ingin menambah foto. Format: JPG, JPEG, PNG, WebP. Bisa pilih banyak foto sekaligus, maks. 20 MB per file.
                        </div>
                        @error('foto')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        @error('foto.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                        {{-- Preview foto baru --}}
                        <div id="previewWrap" class="mt-3 d-none">
                            <p class="small text-muted mb-1">Preview foto baru (<span id="previewCount">0</span> foto):</p>
                            <div id="previewGrid" class="d-flex flex-wrap gap-2"></div>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex gap-2">
                        <a href="{{ route('gallery.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-warning text-white">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewFoto(input) {
        const wrap = document.getElementById('previewWrap');
        const grid = document.getElementById('previewGrid');
        const count = document.getElementById('previewCount');
        if (!grid || !wrap) return;
        grid.innerHTML = '';
        if (input.files && input.files.length > 0) {
            if (count) count.textContent = input.files.length;
            Array.from(input.files).forEach(function (file) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = file.name;
                img.style.width = '110px';
                img.style.height = '85px';
                img.style.objectFit = 'cover';
                img.style.borderRadius = '8px';
                img.style.border = '2px solid #0d6efd';
                grid.appendChild(img);
            });
            wrap.classList.remove('d-none');
        } else {
            wrap.classList.add('d-none');
        }
    }
</script>
@endpush
