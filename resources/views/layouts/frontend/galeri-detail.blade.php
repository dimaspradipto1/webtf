@extends('layouts.frontend.template')

@section('title', ($gallery->judul ?? 'Dokumentasi Visual') . ' — Galeri Teknik Informatika (UIS)')
@section('meta_description', Str::limit(strip_tags($gallery->deskripsi ?? $gallery->judul), 160))

@section('content')
@php
  $allUrls = $gallery->all_foto_urls;
  $coverUrl = $allUrls[0] ?? null;
  $fotoCount = max(1, count($allUrls));
  $katLabel = $gallery->kategori_label;
@endphp

<!-- Header Hero -->
<div class="detail-hero text-white">
  <div class="container">
    <div class="breadcrumb-custom mb-3">
      <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
      <span>/</span>
      <a href="{{ route('homepage.galeri') }}">Galeri Dokumentasi</a>
      <span>/</span>
      <span class="active">{{ Str::limit($gallery->judul ?? 'Detail Dokumentasi', 45) }}</span>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
      <span class="badge px-3 py-2 rounded-pill fw-bold" style="background: #f9dc4b; color: #000000; font-size: 12.5px;">
        <i class="bi bi-tag-fill me-1"></i> {{ $katLabel }}
      </span>
      <span class="badge px-3 py-2 rounded-pill fw-semibold" style="background: rgba(255, 255, 255, 0.15); border: 1px solid rgba(255, 255, 255, 0.25); color: #ffffff; font-size: 12px;">
        <i class="bi bi-calendar3 me-1"></i> {{ optional($gallery->created_at)->translatedFormat('d F Y') }}
      </span>
      <span class="badge px-3 py-2 rounded-pill fw-semibold" style="background: rgba(255, 255, 255, 0.15); border: 1px solid rgba(255, 255, 255, 0.25); color: #ffffff; font-size: 12px;">
        <i class="bi bi-images me-1"></i> {{ $fotoCount }} Foto
      </span>
    </div>
    <h1 class="fw-bold mb-0 text-white" style="font-size: 32px; line-height: 1.35; letter-spacing: -0.5px;">
      {{ $gallery->judul ?? 'Dokumentasi Kegiatan Teknik Informatika' }}
    </h1>
  </div>
</div>

<section class="section-bg-sand py-5">
  <div class="container py-3">
    <div class="row g-4 g-lg-5">

      <!-- Kolom Kiri: Foto Utama, Album Multi-Foto & Deskripsi Rinci (col-lg-8) -->
      <div class="col-lg-8" data-aos="fade-up">

        @if($coverUrl)
          <div class="mb-3 text-center position-relative rounded-4 overflow-hidden shadow-sm border" style="background: #0f172a;">
            <img id="mainGaleriDetailImg" src="{{ $coverUrl }}" alt="{{ $gallery->judul ?? 'Dokumentasi Teknik Informatika' }}" class="galeri-img-main img-fluid" style="max-height: 520px; width: 100%; object-fit: contain;">
            <a id="mainGaleriFullLink" href="{{ $coverUrl }}" target="_blank" class="btn btn-sm btn-dark position-absolute bottom-0 end-0 m-3 rounded-pill px-3 shadow" style="font-size: 12px; background: rgba(0, 0, 0, 0.75); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.2);">
              <i class="bi bi-arrows-fullscreen me-1"></i> Buka Ukuran Penuh
            </a>
          </div>

          @if(count($allUrls) > 1)
            <div class="bg-white p-3 rounded-4 shadow-sm border mb-4">
              <div class="small fw-bold text-dark mb-2">
                <i class="bi bi-images text-warning me-1"></i> Galeri Foto dalam Post Ini ({{ count($allUrls) }} Foto) — Klik foto untuk memperbesar:
              </div>
              <div class="row g-2">
                @foreach($allUrls as $idx => $imgUrl)
                  <div class="col-4 col-sm-3 col-md-2">
                    <button type="button"
                            class="p-0 border rounded-3 overflow-hidden w-100 bg-light galeri-thumb-btn"
                            style="aspect-ratio: 4/3; cursor: pointer;"
                            onclick="document.getElementById('mainGaleriDetailImg').src='{{ $imgUrl }}'; document.getElementById('mainGaleriFullLink').href='{{ $imgUrl }}';">
                      <img src="{{ $imgUrl }}" alt="Foto {{ $idx + 1 }}" style="width: 100%; height: 100%; object-fit: cover;">
                    </button>
                  </div>
                @endforeach
              </div>
            </div>
          @endif
        @else
          <div class="p-5 rounded-4 text-center text-white mb-4 shadow-sm" style="background: #0f172a;">
            <i class="bi bi-camera-fill" style="font-size: 64px; color: #f9dc4b;"></i>
            <h4 class="fw-bold mt-2 mb-0">Dokumentasi Teknik Informatika</h4>
          </div>
        @endif

        <!-- Card Deskripsi Lengkap -->
        <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border mb-4">
          <div class="d-flex align-items-center gap-2 mb-3">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: #fef9c3; color: #000000; display: flex; align-items: center; justify-content: center; font-size: 18px;">
              <i class="bi bi-file-earmark-richtext-fill"></i>
            </div>
            <h3 class="fw-bold mb-0 text-dark" style="font-size: 21px;">Isi Post & Keterangan Kegiatan</h3>
          </div>
          <div class="divider-line mb-4" style="background: #f9dc4b;"></div>

          @if(!empty($gallery->deskripsi))
            <div class="article-content" style="line-height: 1.85; font-size: 15.5px; color: #334155;">
              @if(strip_tags($gallery->deskripsi) !== $gallery->deskripsi)
                {!! $gallery->deskripsi !!}
              @else
                {!! nl2br(e($gallery->deskripsi)) !!}
              @endif
            </div>
          @else
            <p class="text-muted mb-0">
              Dokumentasi visual kegiatan dan publikasi resmi sivitas akademika Program Studi S1 Teknik Informatika — Fakultas Sains dan Teknologi.
            </p>
          @endif

          <!-- Footer Card: Back button & Share buttons -->
          <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-3">
            <a href="{{ route('homepage.galeri') }}" class="btn btn-outline-dark rounded-pill px-4 fw-semibold" style="font-size: 13.5px; border-width: 1.5px;">
              <i class="bi bi-arrow-left me-1"></i> Kembali ke Semua Galeri
            </a>

            @php
              $shareUrl  = urlencode(url()->current());
              $shareText = urlencode('Dokumentasi Teknik Informatika UIS: ' . ($gallery->judul ?? 'Dokumentasi Visual'));
            @endphp
            <div class="d-flex align-items-center gap-2">
              <span class="text-muted small fw-semibold">Bagikan:</span>
              <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" class="btn btn-sm btn-success rounded-circle shadow-sm" style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;background:#25D366;border-color:#25D366;" title="Bagikan ke WhatsApp">
                <i class="bi bi-whatsapp"></i>
              </a>
              <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" class="btn btn-sm btn-primary rounded-circle shadow-sm" style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;background:#1877F2;border-color:#1877F2;" title="Bagikan ke Facebook">
                <i class="bi bi-facebook"></i>
              </a>
              <button type="button" onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan dokumentasi berhasil disalin!');" class="btn btn-sm btn-secondary rounded-circle shadow-sm" style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;" title="Salin Tautan">
                <i class="bi bi-link-45deg"></i>
              </button>
            </div>
          </div>
        </div>

      </div><!-- End col-lg-8 -->

      <!-- Kolom Kanan: Info Metadata & Galeri Lainnya (col-lg-4) -->
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">

        <!-- Card Informasi Metadata -->
        <div class="info-badge-card mb-4">
          <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
            <div style="width: 34px; height: 34px; border-radius: 10px; background: #fef9c3; color: #000000; display: flex; align-items: center; justify-content: center; font-size: 16px;">
              <i class="bi bi-camera-reels-fill"></i>
            </div>
            <h5 class="fw-bold mb-0 text-dark" style="font-size: 16.5px;">Informasi Dokumentasi</h5>
          </div>

          <div class="info-meta-row">
            <span class="info-meta-label">Kategori</span>
            <span class="info-meta-val">
              <span class="badge rounded-pill px-3 py-1" style="background: #000000; color: #f9dc4b; font-size: 12px;">
                <i class="bi bi-tag-fill me-1"></i>{{ $katLabel }}
              </span>
            </span>
          </div>

          <div class="info-meta-row">
            <span class="info-meta-label">Program Studi</span>
            <span class="info-meta-val text-dark fw-semibold">S1 Teknik Informatika</span>
          </div>

          <div class="info-meta-row">
            <span class="info-meta-label">Jumlah Foto</span>
            <span class="info-meta-val text-dark"><i class="bi bi-images me-1 text-muted"></i>{{ $fotoCount }} Foto</span>
          </div>

          <div class="info-meta-row">
            <span class="info-meta-label">Tanggal Terbit</span>
            <span class="info-meta-val text-dark"><i class="bi bi-calendar-event me-1 text-muted"></i>{{ optional($gallery->created_at)->translatedFormat('d F Y') }}</span>
          </div>
        </div>

        <!-- Card Galeri Lainnya -->
        @if(isset($otherGalleries) && $otherGalleries->count() > 0)
          <div class="info-badge-card">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
              <div class="d-flex align-items-center gap-2">
                <div style="width: 34px; height: 34px; border-radius: 10px; background: #fef9c3; color: #000000; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                  <i class="bi bi-images"></i>
                </div>
                <h5 class="fw-bold mb-0 text-dark" style="font-size: 16.5px;">Dokumentasi Lainnya</h5>
              </div>
              <a href="{{ route('homepage.galeri') }}" class="small fw-semibold text-decoration-none text-dark" style="font-size: 12.5px;">Lihat Semua →</a>
            </div>

            <div>
              @foreach($otherGalleries as $other)
                @php
                  $otherCover = $other->cover_url;
                @endphp
                <a href="{{ route('homepage.galeri.detail', $other->slug ?: $other->id) }}" class="other-galeri-item">
                  @if($otherCover)
                    <img src="{{ $otherCover }}" alt="{{ $other->judul }}" class="other-galeri-img">
                  @else
                    <div class="other-galeri-img d-flex align-items-center justify-content-center text-dark" style="background: #fef9c3;">
                      <i class="bi bi-camera-fill small"></i>
                    </div>
                  @endif
                  <div class="d-flex flex-column justify-content-center">
                    <span class="other-galeri-title text-truncate-2" style="font-size: 13.5px; line-height: 1.4;">{{ Str::limit($other->judul, 48) }}</span>
                    <span class="text-muted small mt-1" style="font-size: 11.5px;">
                      <i class="bi bi-calendar3 me-1"></i>{{ optional($other->created_at)->translatedFormat('d M Y') }}
                    </span>
                  </div>
                </a>
              @endforeach
            </div>
          </div>
        @endif

      </div><!-- End col-lg-4 -->

    </div><!-- End row -->
  </div><!-- End container -->
</section>
@endsection
