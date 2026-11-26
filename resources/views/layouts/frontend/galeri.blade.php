@extends('layouts.frontend.template')

@php
  $isHumas = ($kategori ?? '') === 'humas';
  $activeKat = $kategori ?? 'all';
  $searchQuery = $search ?? '';
  $catList = $galleryCategories ?? \App\Models\Category::getOptions('galeri');
@endphp

@section('title', ($isHumas ? 'Galeri & Kegiatan Humas' : 'Galeri & Dokumentasi') . ' — Teknik Informatika (UIS)')
@section('meta_description', 'Postingan galeri dokumentasi kegiatan perkuliahan, praktikum laboratorium, seminar, dan kemahasiswaan Program Studi S1 Teknik Informatika.')

@section('content')
@include('layouts.frontend.partials.hero-header', [
    'pageKey' => 'galeri',
    'defaultJudul' => 'Galeri & Dokumentasi Kegiatan',
    'defaultSubjudul' => 'Arsip postingan dokumentasi visual kegiatan akademik, laboratorium, seminar, dan prestasi mahasiswa S1 Teknik Informatika.',
    'defaultBreadcrumb' => 'Galeri & Dokumentasi'
])

<style>
  .galeri-filter-bar {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 16px 20px;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
    margin-bottom: 32px;
  }
  .galeri-cat-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 15px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid #e2e8f0;
    color: #334155;
    background: #ffffff;
    transition: all 0.2s ease;
  }
  .galeri-cat-pill:hover {
    border-color: #000000;
    color: #000000;
    background: #fef9c3;
  }
  .galeri-cat-pill.active {
    background: #000000;
    border-color: #000000;
    color: #f9dc4b;
  }
  .galeri-post-card {
    background: #ffffff;
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
  }
  .galeri-post-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 34px rgba(15, 23, 42, 0.10);
    border-color: #f9dc4b;
  }
  .galeri-post-thumb {
    position: relative;
    aspect-ratio: 16 / 10;
    width: 100%;
    overflow: hidden;
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
  }
  .galeri-post-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
    display: block;
  }
  .galeri-post-card:hover .galeri-post-thumb img {
    transform: scale(1.05);
  }
  .galeri-post-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #fef9c3 0%, #fde047 100%);
    color: #0f172a;
  }
  .galeri-post-badge-cat {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #000000;
    color: #f9dc4b;
    font-size: 11.5px;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 999px;
    z-index: 2;
  }
  .galeri-post-badge-count {
    position: absolute;
    bottom: 12px;
    right: 12px;
    background: rgba(15, 23, 42, 0.85);
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 999px;
    z-index: 2;
  }
  .galeri-post-body {
    padding: 20px 22px 22px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
  }
  .galeri-post-meta {
    font-size: 12px;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
  }
  .galeri-post-title {
    font-size: 16.5px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.4;
    margin-bottom: 8px;
  }
  .galeri-post-desc {
    font-size: 13.5px;
    color: #475569;
    line-height: 1.6;
    margin-bottom: 16px;
    flex-grow: 1;
  }
  .galeri-post-link {
    font-size: 13px;
    font-weight: 700;
    color: #0f172a;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: auto;
  }
</style>

<section class="section-bg-sand py-5">
  <div class="container">
    {{-- Filter Kategori & Pencarian Post Galeri --}}
    <div class="galeri-filter-bar">
      <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('homepage.galeri', $searchQuery ? ['q' => $searchQuery] : []) }}"
             class="galeri-cat-pill {{ empty($kategori) || $kategori === 'all' ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i> Semua Kategori
          </a>
          @foreach($catList as $cat)
            @php
              $catSlug = $cat->slug ?? strtolower($cat->name);
              $isActiveCat = strtolower((string) $kategori) === strtolower((string) $catSlug) || strtolower((string) $kategori) === strtolower((string) $cat->name);
            @endphp
            <a href="{{ route('homepage.galeri', array_filter(['kategori' => $catSlug, 'q' => $searchQuery])) }}"
               class="galeri-cat-pill {{ $isActiveCat ? 'active' : '' }}">
              <i class="bi {{ $cat->icon ?: 'bi-tag' }}"></i> {{ $cat->name }}
            </a>
          @endforeach
        </div>

        <form action="{{ route('homepage.galeri') }}" method="GET" class="d-flex align-items-center gap-2">
          @if(!empty($kategori) && $kategori !== 'all')
            <input type="hidden" name="kategori" value="{{ $kategori }}">
          @endif
          <div class="input-group input-group-sm" style="width: 240px;">
            <input type="text" name="q" class="form-control rounded-start-pill ps-3" placeholder="Cari post galeri..." value="{{ $searchQuery }}">
            <button type="submit" class="btn btn-dark text-warning rounded-end-pill px-3" aria-label="Cari">
              <i class="bi bi-search"></i>
            </button>
          </div>
          @if(!empty($kategori) || $searchQuery !== '')
            <a href="{{ route('homepage.galeri') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Reset</a>
          @endif
        </form>
      </div>
    </div>

    @if($galleries->isEmpty())
      <div class="text-center py-5 bg-white rounded-4 border shadow-sm">
        <i class="bi bi-images fs-1 text-muted d-block mb-2"></i>
        <h5 class="fw-bold text-dark mb-1">Belum Ada Postingan Galeri</h5>
        <p class="text-muted small mb-3">Belum ada dokumentasi kegiatan yang sesuai dengan filter pencarian Anda.</p>
        <a href="{{ route('homepage.galeri') }}" class="btn btn-sm btn-dark text-warning rounded-pill px-4 fw-semibold">
          Lihat Semua Galeri
        </a>
      </div>
    @else
      <div class="row g-4">
        @foreach($galleries as $item)
          @php
            $coverUrl = $item->cover_url;
            $fotoCount = count($item->all_foto_paths);
          @endphp
          <div class="col-md-6 col-lg-4" data-aos="fade-up">
            <a href="{{ route('homepage.galeri.detail', $item->slug ?: $item->id) }}" class="text-decoration-none d-block h-100">
              <article class="galeri-post-card">
                <div class="galeri-post-thumb">
                  <span class="galeri-post-badge-cat">
                    <i class="bi bi-tag-fill me-1"></i>{{ $item->kategori_label }}
                  </span>
                  @if($fotoCount > 1)
                    <span class="galeri-post-badge-count">
                      <i class="bi bi-images me-1"></i>{{ $fotoCount }} Foto
                    </span>
                  @endif

                  @if($coverUrl)
                    <img src="{{ $coverUrl }}" alt="{{ $item->judul ?? 'Dokumentasi UIS' }}" loading="lazy">
                  @else
                    <div class="galeri-post-placeholder">
                      <i class="bi bi-camera-fill fs-1 mb-1"></i>
                      <span class="small fw-bold">Dokumentasi TI</span>
                    </div>
                  @endif
                </div>

                <div class="galeri-post-body">
                  <div class="galeri-post-meta">
                    <span><i class="bi bi-calendar3 me-1"></i>{{ optional($item->created_at)->translatedFormat('d M Y') }}</span>
                    <span>•</span>
                    <span><i class="bi bi-images me-1"></i>{{ max(1, $fotoCount) }} Foto</span>
                  </div>
                  <h3 class="galeri-post-title">{{ $item->judul ?: 'Dokumentasi Kegiatan Teknik Informatika' }}</h3>
                  <p class="galeri-post-desc">
                    {{ \Illuminate\Support\Str::limit(trim(strip_tags((string) ($item->deskripsi ?: 'Dokumentasi kegiatan akademik dan kemahasiswaan Program Studi S1 Teknik Informatika.'))), 115) }}
                  </p>
                  <div class="galeri-post-link">
                    <span>Baca Selengkapnya</span>
                    <i class="bi bi-arrow-right"></i>
                  </div>
                </div>
              </article>
            </a>
          </div>
        @endforeach
      </div>

      @if(method_exists($galleries, 'links'))
        <div class="d-flex justify-content-center mt-5">
          {{ $galleries->links() }}
        </div>
      @endif
    @endif
  </div>
</section>
@endsection
