<!-- ═══════════════════════════════════════════════
     9.5 GALERI DOKUMENTASI & KEGIATAN KAMPUS (POST CARD STYLE)
═══════════════════════════════════════════════ -->
<style>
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
    padding: 20px;
    text-align: center;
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
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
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
    backdrop-filter: blur(4px);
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
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .galeri-post-desc {
    font-size: 13.5px;
    color: #475569;
    line-height: 1.6;
    margin-bottom: 16px;
    flex-grow: 1;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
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
  .galeri-post-card:hover .galeri-post-link {
    color: #ca8a04;
  }
</style>

<section class="section-bg-sand py-5" id="galeri">
  <div class="container py-3">
    <div class="d-flex align-items-end justify-content-between mb-5 flex-wrap gap-3" data-aos="fade-up">
      <div>
        <div class="section-label mb-2">Dokumentasi Visual</div>
        <h2 class="section-title mb-0">Galeri & <em>Kegiatan Teknik Informatika</em></h2>
      </div>
      <a href="{{ route('homepage.galeri') }}" class="btn-outline-hero" style="font-size: 13.5px; padding: 10px 22px;">
        <i class="bi bi-images me-1"></i> Lihat Semua Galeri
      </a>
    </div>

    @php
      $defaultGalleries = collect([
        (object)[
          'judul' => 'Praktikum Komputasi Awan & Jaringan di Lab Cisco UIS',
          'deskripsi' => 'Aktivitas mahasiswa dalam implementasi routing, switching, dan simulasi keamanan jaringan.',
          'kategori' => 'universitas',
          'url' => null,
          'slug' => null,
          'created_at' => now(),
          'id' => null
        ],
        (object)[
          'judul' => 'Workshop Technopreneurship & Pembuatan Startup Digital',
          'deskripsi' => 'Pelatihan intensif pengembangan MVP aplikasi mobile bersama praktisi industri teknologi.',
          'kategori' => 'universitas',
          'url' => null,
          'slug' => null,
          'created_at' => now(),
          'id' => null
        ],
        (object)[
          'judul' => 'Kunjungan Industri ke Kawasan Manufaktur & Data Center Batam',
          'deskripsi' => 'Pengenalan operasional infrastruktur server skala enterprise dan lini produksi otomatis.',
          'kategori' => 'universitas',
          'url' => null,
          'slug' => null,
          'created_at' => now(),
          'id' => null
        ]
      ]);

      $displayGalleries = (isset($galleries) && $galleries->count() > 0) ? $galleries->take(6) : $defaultGalleries;
    @endphp

    <div class="row g-4">
      @foreach($displayGalleries as $index => $gal)
        @php
          $galUrl = !empty($gal->id)
            ? route('homepage.galeri.detail', $gal->slug ?: $gal->id)
            : route('homepage.galeri');
          $coverUrl = method_exists($gal, 'getCoverUrlAttribute') ? $gal->cover_url : (!empty($gal->url) ? asset('storage/' . $gal->url) : null);
          $fotoCount = isset($gal->all_foto_paths) ? count($gal->all_foto_paths) : (!empty($coverUrl) ? 1 : 0);
          $katLabel = $gal->kategori_label ?? ucwords(str_replace(['-', '_'], ' ', $gal->kategori ?? 'Dokumentasi'));
          $dateStr = !empty($gal->created_at) ? \Carbon\Carbon::parse($gal->created_at)->translatedFormat('d M Y') : now()->translatedFormat('d M Y');
        @endphp
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
          <a href="{{ $galUrl }}" class="text-decoration-none d-block h-100">
            <article class="galeri-post-card">
              <div class="galeri-post-thumb">
                <span class="galeri-post-badge-cat">
                  <i class="bi bi-tag-fill me-1"></i>{{ $katLabel }}
                </span>
                @if($fotoCount > 1)
                  <span class="galeri-post-badge-count">
                    <i class="bi bi-images me-1"></i>{{ $fotoCount }} Foto
                  </span>
                @endif

                @if($coverUrl)
                  <img src="{{ $coverUrl }}" alt="{{ $gal->judul }}" loading="lazy">
                @else
                  <div class="galeri-post-placeholder">
                    <i class="bi bi-camera-fill fs-1 mb-1"></i>
                    <span class="small fw-bold">Dokumentasi Kegiatan TI</span>
                  </div>
                @endif
              </div>

              <div class="galeri-post-body">
                <div class="galeri-post-meta">
                  <span><i class="bi bi-calendar3 me-1"></i>{{ $dateStr }}</span>
                  <span>•</span>
                  <span><i class="bi bi-camera me-1"></i>Galeri Prodi</span>
                </div>
                <h3 class="galeri-post-title">{{ $gal->judul ?: 'Dokumentasi Kegiatan Teknik Informatika' }}</h3>
                <p class="galeri-post-desc">
                  {{ \Illuminate\Support\Str::limit(trim(strip_tags((string) ($gal->deskripsi ?: 'Dokumentasi kegiatan akademik dan kemahasiswaan Program Studi S1 Teknik Informatika.'))), 110) }}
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
  </div>
</section>
