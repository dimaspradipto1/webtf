  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

      <ul class="sidebar-nav" id="sidebar-nav">

          <!-- 1. Beranda / Dashboard -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('dashboard') ? '' : 'collapsed' }}" href="{{ route('dashboard') }}">
                  <i class="bi bi-grid"></i>
                  <span>Dashboard</span>
              </a>
          </li><!-- End Dashboard Nav -->

          @php
              $currentUser = Auth::user();
              $isAdmin = $currentUser?->isAdmin();
              $isPenulis = $currentUser?->hasExactRole('penulis');
              $isOrganisasi = $currentUser?->hasExactRole('organisasi');
          @endphp

          @if($isAdmin)
          <!-- 1. Konten Beranda -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('banner.*') || Route::is('homepage-stat.*') || Route::is('layanan-terkait.*') || Route::is('social-media.*') || Route::is('feature.*') || Route::is('pmb-setting.*') || Route::is('partner.*') || Route::is('prestasi.*') || Route::is('organisasi-mahasiswa.*') ? '' : 'collapsed' }}" data-bs-target="#beranda-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-layout-text-window-reverse"></i><span>Konten Beranda</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="beranda-nav" class="nav-content collapse {{ Route::is('banner.*') || Route::is('homepage-stat.*') || Route::is('layanan-terkait.*') || (Route::is('social-media.*') && request('kategori') !== 'humas') || Route::is('feature.*') || Route::is('pmb-setting.*') || Route::is('partner.*') || Route::is('prestasi.*') || Route::is('organisasi-mahasiswa.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('banner.index') }}" class="{{ Route::is('banner.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Banner Hero</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('homepage-stat.index') }}" class="{{ Route::is('homepage-stat.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Angka Statistik Beranda</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('sambutan-rektor.index') }}#video-profil" class="{{ Route::is('sambutan-rektor.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Video Profil Prodi</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('feature.index') }}" class="{{ Route::is('feature.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Keunggulan Program Studi</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('pmb-setting.index') }}" class="{{ Route::is('pmb-setting.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Banner PMB & Pendaftaran</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('prestasi.index') }}" class="{{ Route::is('prestasi.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Prestasi Mahasiswa</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('organisasi-mahasiswa.index') }}" class="{{ Route::is('organisasi-mahasiswa.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Organisasi Mahasiswa</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('layanan-terkait.index') }}" class="{{ Route::is('layanan-terkait.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Layanan Terkait</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('social-media.index', ['kategori' => 'universitas']) }}" class="{{ Route::is('social-media.*') && request('kategori') !== 'humas' ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Media Sosial Fakultas Sains dan Teknologi</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('partner.index') }}" class="{{ Route::is('partner.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Mitra Kerjasama Riset</span>
                      </a>
                  </li>
              </ul>
          </li>

          <!-- 2. PROFIL (Sesuai Urutan Menu Header) -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('milestone.*') || Route::is('sambutan-dekan.*') || Route::is('sambutan-rektor.*') || Route::is('about.*') || Route::is('pimpinan.*') || Route::is('struktur-organisasi.*') || Route::is('visimisi.*') || Route::is('sarana.*') ? '' : 'collapsed' }}" data-bs-target="#profil-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-building"></i><span>Profil</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="profil-nav" class="nav-content collapse {{ Route::is('milestone.*') || Route::is('sambutan-dekan.*') || Route::is('sambutan-rektor.*') || Route::is('about.*') || Route::is('pimpinan.*') || Route::is('struktur-organisasi.*') || Route::is('visimisi.*') || Route::is('sarana.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
              <li>
                <a href="{{ route('milestone.index') }}" class="{{ Route::is('milestone.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Sejarah YAPISTA</span>
                </a>
              </li>
              <li>
                <a href="{{ route('sambutan-rektor.index') }}" class="{{ Route::is('sambutan-dekan.*') || Route::is('sambutan-rektor.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Sambutan Kaprodi TF</span>
                </a>
              </li>
              <li>
                <a href="{{ route('about.index') }}" class="{{ Route::is('about.*') || Route::is('pimpinan.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Profil Pimpinan</span>
                </a>
              </li>
              <li>
                <a href="{{ route('struktur-organisasi.index') }}" class="{{ Route::is('struktur-organisasi.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Struktur Organisasi</span>
                </a>
              </li>
              <li>
                <a href="{{ route('visimisi.index') }}" class="{{ Route::is('visimisi.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Visi Misi dan Tujuan TF</span>
                </a>
              </li>
              <li>
                <a href="{{ route('sarana.index') }}" class="{{ Route::is('sarana.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Fasilitas Kampus</span>
                </a>
              </li>
            </ul>
          </li>

          <!-- 3. AKADEMIK -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('akademik.kalender') || Route::is('kurikulum.*') ? '' : 'collapsed' }}" data-bs-target="#akademik-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-mortarboard"></i><span>Akademik</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="akademik-nav" class="nav-content collapse {{ Route::is('akademik.kalender') || Route::is('kurikulum.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
              <li>
                <a href="{{ route('akademik.kalender') }}" class="{{ Route::is('akademik.kalender') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Kalender Akademik</span>
                </a>
              </li>
              <li>
                <a href="{{ route('kurikulum.index') }}" class="{{ Route::is('kurikulum.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Kurikulum Teknik Informatika</span>
                </a>
              </li>
            </ul>
          </li>

          <!-- 4. DOSEN -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('dosen.*') ? '' : 'collapsed' }}" href="{{ route('dosen.index') }}">
              <i class="bi bi-person-workspace"></i><span>Dosen</span>
            </a>
          </li>

          <!-- 5. PUBLIKASI -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('publikasi.*') ? '' : 'collapsed' }}" href="{{ route('publikasi.index') }}">
              <i class="bi bi-journal-richtext"></i><span>Publikasi</span>
            </a>
          </li>

          <!-- 5b. PENELITIAN & PENGABDIAN -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('penelitian.*') ? '' : 'collapsed' }}" href="{{ route('penelitian.index') }}">
              <i class="bi bi-lightbulb"></i><span>Penelitian & Pengabdian</span>
            </a>
          </li>

          <!-- 6. PORTAL (Tracer Study, E-Dokumen, SOP, Akreditasi, Beasiswa, Informasi) -->
          @php
            $isPortalNavActive = Route::is('testimonial.*') || Route::is('unduhan.*') || Route::is('template-dokumen.*') || (Route::is('akademik.portal.*') && !in_array(request()->route('tipe'), ['pendaftaran-pmb', 'informasi-pmb', 'pengumuman-pmb'])) || Route::is('beasiswa.*');
            $isPmbNavActive = in_array(request()->route('tipe'), ['pendaftaran-pmb', 'informasi-pmb', 'pengumuman-pmb']);
          @endphp
          <li class="nav-item">
            <a class="nav-link {{ $isPortalNavActive ? '' : 'collapsed' }}" data-bs-target="#portal-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-compass"></i><span>Portal Layanan</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="portal-nav" class="nav-content collapse {{ $isPortalNavActive ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
              <li>
                <a href="{{ route('akademik.portal.edit', 'tracer-study') }}" class="{{ request()->route('tipe') === 'tracer-study' ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Tracer Study (Link GDrive)</span>
                </a>
              </li>
              <li>
                <a href="{{ route('testimonial.index') }}" class="{{ Route::is('testimonial.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Testimoni Alumni</span>
                </a>
              </li>
              <li>
                <a href="{{ route('unduhan.index') }}" class="{{ Route::is('unduhan.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>E-Dokumen</span>
                </a>
              </li>
              <li>
                <a href="{{ route('template-dokumen.index') }}" class="{{ Route::is('template-dokumen.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>SOP</span>
                </a>
              </li>
              <li>
                <a href="{{ route('akademik.portal.edit', 'dokumen-akreditasi-tf') }}" class="{{ request()->route('tipe') === 'dokumen-akreditasi-tf' ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Dokumen Akreditasi TF</span>
                </a>
              </li>
              <li>
                <a href="{{ route('akademik.portal.edit', 'sertifikat-akreditasi') }}" class="{{ request()->route('tipe') === 'sertifikat-akreditasi' ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Sertifikat Akreditasi</span>
                </a>
              </li>
              <li>
                <a href="{{ route('akademik.portal.edit', 'laminfokom') }}" class="{{ request()->route('tipe') === 'laminfokom' ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>LAMINFOKOM (Link URL)</span>
                </a>
              </li>
              <li>
                <a href="{{ route('akademik.portal.edit', 'ban-pt') }}" class="{{ request()->route('tipe') === 'ban-pt' ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>BAN-PT (Link URL)</span>
                </a>
              </li>
              <li>
                <a href="{{ route('beasiswa.index') }}" class="{{ Route::is('beasiswa.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Beasiswa</span>
                </a>
              </li>
            </ul>
          </li>

          <!-- 6b. GALERI DOKUMENTASI (Post Galeri - Di Bawah Portal Layanan) -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('gallery.*') ? '' : 'collapsed' }}" data-bs-target="#galeri-post-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-images"></i><span>Galeri Dokumentasi</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="galeri-post-nav" class="nav-content collapse {{ Route::is('gallery.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
              <li>
                <a href="{{ route('gallery.index') }}" class="{{ Route::is('gallery.index') || Route::is('gallery.edit') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Daftar Post Galeri</span>
                </a>
              </li>
              <li>
                <a href="{{ route('gallery.create') }}" class="{{ Route::is('gallery.create') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Tulis Post Galeri</span>
                </a>
              </li>
            </ul>
          </li>

          <!-- 7. PMB (Penerimaan Mahasiswa Baru - Dropdown Sendiri) -->
          <li class="nav-item">
            <a class="nav-link {{ $isPmbNavActive ? '' : 'collapsed' }}" data-bs-target="#pmb-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-person-plus-fill"></i><span>PMB</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="pmb-nav" class="nav-content collapse {{ $isPmbNavActive ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
              <li>
                <a href="{{ route('akademik.portal.edit', 'pendaftaran-pmb') }}" class="{{ request()->route('tipe') === 'pendaftaran-pmb' ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Pendaftaran PMB (Link URL)</span>
                </a>
              </li>
              <li>
                <a href="{{ route('akademik.portal.edit', 'informasi-pmb') }}" class="{{ request()->route('tipe') === 'informasi-pmb' ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Informasi PMB</span>
                </a>
              </li>
              <li>
                <a href="{{ route('akademik.portal.edit', 'pengumuman-pmb') }}" class="{{ request()->route('tipe') === 'pengumuman-pmb' ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Pengumuman PMB</span>
                </a>
              </li>
            </ul>
          </li>
          @elseif($isOrganisasi)
          <li class="nav-item">
            <a class="nav-link {{ Route::is('organisasi-mahasiswa.*') ? '' : 'collapsed' }}" href="{{ route('organisasi-mahasiswa.index') }}">
              <i class="bi bi-people-fill"></i><span>Organisasi Mahasiswa</span>
            </a>
          </li>
          @endif

          @if($isAdmin || $isPenulis)
          <!-- 7. Informasi (Berita & FAQ) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('news.*') || Route::is('faq.*') ? '' : 'collapsed' }}" data-bs-target="#informasi-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-newspaper"></i><span>Berita & Informasi</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="informasi-nav" class="nav-content collapse {{ Route::is('news.*') || Route::is('faq.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('news.index') }}" class="{{ Route::is('news.index') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Berita & Undangan</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('news.create') }}" class="{{ Route::is('news.create') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Tulis Berita</span>
                      </a>
                  </li>
                  @if($isAdmin)
                  <li>
                      <a href="{{ route('faq.index') }}" class="{{ Route::is('faq.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>FAQ Informasi</span>
                      </a>
                  </li>
                  @endif
              </ul>
          </li>

          <!-- 8. Pengumuman & Agenda (Menu Khusus) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('announcements.*') || Route::is('agenda.*') ? '' : 'collapsed' }}" data-bs-target="#pengumuman-agenda-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-calendar-event"></i><span>Pengumuman & Agenda</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="pengumuman-agenda-nav" class="nav-content collapse {{ Route::is('announcements.*') || Route::is('agenda.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('announcements.index') }}" class="{{ Route::is('announcements.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Pengumuman</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('agenda.index') }}" class="{{ Route::is('agenda.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Agenda</span>
                      </a>
                  </li>
              </ul>
          </li>
          @endif

          @if($isAdmin)
          <!-- Kategori -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('category.*') ? '' : 'collapsed' }}" href="{{ route('category.index') }}">
                  <i class="bi bi-tags"></i>
                  <span>Kategori</span>
              </a>
          </li>

          <!-- 8. Kontak -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('contact.*') ? '' : 'collapsed' }}" href="{{ route('contact.index') }}">
                  <i class="bi bi-telephone"></i>
                  <span>Kontak</span>
              </a>
          </li>
          @endif

          <li class="nav-heading">Pengaturan & Administrator</li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('user.my-profile') || Route::is('profil.*') ? '' : 'collapsed' }}" href="{{ route('user.my-profile') }}">
                  <i class="bi bi-person"></i>
                  <span>Profil Akun</span>
              </a>
          </li>

          @if($isAdmin)
          <li class="nav-item">
              <a class="nav-link {{ Route::is('page-header.*') ? '' : 'collapsed' }}" href="{{ route('page-header.index') }}">
                  <i class="bi bi-sliders"></i>
                  <span>Header & Breadcrumb</span>
              </a>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('topbar.*') ? '' : 'collapsed' }}" href="{{ route('topbar.index') }}">
                  <i class="bi bi-window-dock"></i>
                  <span>Topbar & Marquee</span>
              </a>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('theme.*') ? '' : 'collapsed' }}" href="{{ route('theme.index') }}">
                  <i class="bi bi-palette-fill"></i>
                  <span>Warna Header, Footer & Layout</span>
              </a>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('bahasa.*') ? '' : 'collapsed' }}" href="{{ route('bahasa.index') }}">
                  <i class="bi bi-translate"></i>
                  <span>Pengaturan Bahasa</span>
              </a>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('user.*') ? '' : 'collapsed' }}" href="{{ route('user.index') }}">
                  <i class="bi bi-people"></i>
                  <span>Manajemen Pengguna</span>
              </a>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('backup.*') ? '' : 'collapsed' }}" href="{{ route('backup.index') }}">
                  <i class="bi bi-database-check"></i>
                  <span>Backup Database & Storage</span>
              </a>
          </li>
          @endif

      </ul>

  </aside>
