<!DOCTYPE html>
<html lang="id">
@php
  if (!isset($cleanWa) || empty($cleanWa)) {
      $cleanWa = '';
      if (!empty($contact->no_wa)) {
          $cleanWa = preg_replace('/[^0-9]/', '', $contact->no_wa);
          if (strpos($cleanWa, '08') === 0) {
              $cleanWa = '628' . substr($cleanWa, 2);
          } elseif (strpos($cleanWa, '8') === 0) {
              $cleanWa = '628' . substr($cleanWa, 1);
          }
      }
  }
  $isHome = request()->routeIs('homepage') || request()->routeIs('homepage.galeri');
@endphp
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="referrer" content="strict-origin-when-cross-origin">
  <title>@yield('title', 'Teknik Informatika (UIS) | Unggul, Profesional & Berintegritas')</title>
  <meta name="description" content="@yield('meta_description', 'Portal Resmi Teknik Informatika (UIS) — Menyelenggarakan Pendidikan Tinggi Berkualitas, Riset Terapan, dan Pengabdian Masyarakat Berdaya Saing Global.')">
  <meta name="keywords" content="@yield('meta_keywords', 'teknik informatika, uis, pmb uis, pendaftaran uis, kampus batam, perguruan tinggi batam, pendidikan tinggi, riset terpadu')">
  <meta name="author" content="@yield('meta_author', 'Teknik Informatika')">

  <!-- Open Graph / Facebook / WhatsApp / Telegram Preview -->
  <meta property="og:type" content="@yield('og_type', 'website')">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:title" content="@yield('og_title', View::yieldContent('title', 'Teknik Informatika (UIS) | Unggul, Profesional & Berintegritas'))">
  <meta property="og:description" content="@yield('og_description', View::yieldContent('meta_description', 'Portal Resmi Teknik Informatika (UIS) — Menyelenggarakan Pendidikan Tinggi Berkualitas, Riset Terapan, dan Pengabdian Masyarakat Berdaya Saing Global.'))">
  <meta property="og:image" content="@yield('og_image', asset('assets/img/logouis.png'))">
  <meta property="og:image:secure_url" content="@yield('og_image', asset('assets/img/logouis.png'))">
  <meta property="og:image:width" content="@yield('og_image_width', '1200')">
  <meta property="og:image:height" content="@yield('og_image_height', '630')">
  <meta property="og:image:type" content="@yield('og_image_type', 'image/jpeg')">
  <meta property="og:site_name" content="Teknik Informatika">

  <!-- Twitter / X Cards -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:url" content="{{ url()->current() }}">
  <meta name="twitter:title" content="@yield('og_title', View::yieldContent('title', 'Teknik Informatika (UIS) | Unggul, Profesional & Berintegritas'))">
  <meta name="twitter:description" content="@yield('og_description', View::yieldContent('meta_description', 'Portal Resmi Teknik Informatika (UIS) — Menyelenggarakan Pendidikan Tinggi Berkualitas, Riset Terapan, dan Pengabdian Masyarakat Berdaya Saing Global.'))">
  <meta name="twitter:image" content="@yield('og_image', asset('assets/img/logouis.png'))">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('assets/img/logouis.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/img/logouis.png') }}">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- AOS Animation CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <!-- Swiper Slider CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

  <!-- Master Unified Frontend CSS -->
  <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}?v={{ file_exists(public_path('frontend/css/style.css')) ? filemtime(public_path('frontend/css/style.css')) : time() }}">

  @stack('styles')

  @php
    $thHdrBg = $themeSetting?->header_bg_color ?: '#f9dc4b';
    $thHdrTxt = $themeSetting?->header_text_color ?: '#ffffff';
    $thHdrActBg = $themeSetting?->header_active_bg_color ?: '#000000';
    $thHdrActTxt = $themeSetting?->header_active_text_color ?: '#ffffff';
    $thHdrLogBg = $themeSetting?->header_login_bg_color ?: '#000000';
    $thHdrLogTxt = $themeSetting?->header_login_text_color ?: '#ffffff';
    $thHdrLangBg = $themeSetting?->header_lang_bg_color ?: '#000000';
    $thHdrLangTxt = $themeSetting?->header_lang_text_color ?: '#ffffff';
    $thHdrShadow = $themeSetting?->header_shadow_color ?: $thHdrBg;
    $thHdrSticky = $themeSetting ? ($themeSetting->header_is_sticky ?? true) : true;
    $thTopBg = $themeSetting?->topbar_bg_color ?: '#000000';
    $thTopTxt = $themeSetting?->topbar_text_color ?: '#ffffff';
    $thTopSocBg = $themeSetting?->topbar_social_bg_color ?: '#ffffff';
    $thTopSocTxt = $themeSetting?->topbar_social_text_color ?: '#000000';
    $thAccent = $themeSetting?->accent_color ?: '#f9dc4b';
    $thFtrBg = $themeSetting?->footer_bg_color ?: '#000000';
    $thFtrTxt = $themeSetting?->footer_text_color ?: '#ffffff';
    $thFtrHead = $themeSetting?->footer_heading_color ?: '#f9dc4b';
    $thFtrBorder = $themeSetting?->footer_border_top_color ?: '#f9dc4b';
    $thFtrLink = $themeSetting?->footer_link_color ?: '#ffffff';
    $thFtrLinkHov = $themeSetting?->footer_link_hover_color ?: '#f9dc4b';
    $thFtrSocBg = $themeSetting?->footer_social_bg_color ?: '#f9dc4b';
    $thFtrSocTxt = $themeSetting?->footer_social_text_color ?: '#000000';

    $thMobPanelBg = $themeSetting?->mobile_panel_bg_color ?: $thHdrBg;
    $thMobPanelBorder = $themeSetting?->mobile_panel_border_color ?: '#000000';
    $thMobItemBg = $themeSetting?->mobile_item_bg_color ?: '#ffffff';
    $thMobItemTxt = $themeSetting?->mobile_item_text_color ?: '#000000';
    $thMobActBg = $themeSetting?->mobile_active_bg_color ?: $thHdrActBg;
    $thMobActTxt = $themeSetting?->mobile_active_text_color ?: $thHdrActTxt;
    $thMobDdBg = $themeSetting?->mobile_dropdown_bg_color ?: '#ffffff';
    $thMobDdTxt = $themeSetting?->mobile_dropdown_text_color ?: '#000000';
    $thMobHamBg = $themeSetting?->mobile_hamburger_bg_color ?: '#ffffff';
    $thMobHamIcon = $themeSetting?->mobile_hamburger_icon_color ?: '#000000';
  @endphp
  <style id="dynamic-theme-styles">
    html, body {
      margin: 0 !important;
      padding: 0 !important;
      border: none !important;
      outline: none !important;
    }
    :root {
      --hdr-bg: {{ $thHdrBg }};
      --hdr-text: {{ $thHdrTxt }};
      --hdr-act-bg: {{ $thHdrActBg }};
      --hdr-act-text: {{ $thHdrActTxt }};
      --hdr-log-bg: {{ $thHdrLogBg }};
      --hdr-log-text: {{ $thHdrLogTxt }};
      --hdr-lang-bg: {{ $thHdrLangBg }};
      --hdr-lang-text: {{ $thHdrLangTxt }};
      --hdr-shadow: {{ $thHdrShadow }};
      --mob-panel-bg: {{ $thMobPanelBg }};
      --mob-panel-border: {{ $thMobPanelBorder }};
      --mob-item-bg: {{ $thMobItemBg }};
      --mob-item-text: {{ $thMobItemTxt }};
      --mob-act-bg: {{ $thMobActBg }};
      --mob-act-text: {{ $thMobActTxt }};
      --mob-dd-bg: {{ $thMobDdBg }};
      --mob-dd-text: {{ $thMobDdTxt }};
      --mob-ham-bg: {{ $thMobHamBg }};
      --mob-ham-icon: {{ $thMobHamIcon }};
      --topbar-custom-bg: {{ $thTopBg }};
      --topbar-custom-text: {{ $thTopTxt }};
      --topbar-soc-bg: {{ $thTopSocBg }};
      --topbar-soc-txt: {{ $thTopSocTxt }};
      --accent-custom: {{ $thAccent }};
      --ftr-bg: {{ $thFtrBg }};
      --ftr-text: {{ $thFtrTxt }};
      --ftr-head: {{ $thFtrHead }};
      --ftr-border: {{ $thFtrBorder }};
      --ftr-link: {{ $thFtrLink }};
      --ftr-link-hov: {{ $thFtrLinkHov }};
      --ftr-soc-bg: {{ $thFtrSocBg }};
      --ftr-soc-txt: {{ $thFtrSocTxt }};
    }
    .topbar-main {
      background: var(--topbar-custom-bg) !important;
      color: var(--topbar-custom-text) !important;
    }
    .topbar-main a, .topbar-main .topbar-marquee-text {
      color: var(--topbar-custom-text) !important;
    }
    .topbar-main .topbar-sosmed-btn {
      background: var(--topbar-soc-bg) !important;
      color: var(--topbar-soc-txt) !important;
    }
    .topbar-main .topbar-search-btn {
      color: var(--topbar-soc-txt) !important;
    }
    .navbar-main {
      background: var(--hdr-bg) !important;
      border: none !important;
      border-top: none !important;
      border-bottom: none !important;
      outline: none !important;
      top: -2px !important;
      margin-top: -2px !important;
      padding-top: 22px !important;
      box-shadow: 0 -8px 0 0 var(--hdr-shadow), 0 4px 18px rgba(0, 0, 0, 0.12) !important;
      {{ $thHdrSticky ? 'position: sticky;' : 'position: relative;' }}
    }
    .brand-title-main {
      color: var(--hdr-text) !important;
    }
    .brand-subtitle-main {
      color: var(--hdr-text) !important;
      opacity: 0.88 !important;
    }
    .nav-link-custom:not(.uis-lang-toggle) {
      color: var(--hdr-text) !important;
    }
    .nav-link-custom:not(.uis-lang-toggle):hover,
    .nav-link-custom:not(.uis-lang-toggle).active,
    .show > .nav-link-custom:not(.uis-lang-toggle) {
      background: var(--hdr-act-bg) !important;
      color: var(--hdr-act-text) !important;
    }
    /* Kustomisasi Warna Menu Mobile & Tablet (< 1200px) */
    @media (max-width: 1199.98px) {
      .navbar-main .navbar-toggler {
        background: var(--mob-ham-bg) !important;
        border: 2px solid var(--mob-panel-border) !important;
        border-radius: 12px !important;
        padding: 6px 10px !important;
      }
      .navbar-main .navbar-toggler-icon {
        background-image: none !important;
        position: relative;
        width: 22px;
        height: 16px;
        display: inline-block;
        border-top: 2px solid var(--mob-ham-icon) !important;
        border-bottom: 2px solid var(--mob-ham-icon) !important;
      }
      .navbar-main .navbar-toggler-icon::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        height: 2px;
        background: var(--mob-ham-icon) !important;
      }
      .navbar-main .navbar-collapse {
        background: var(--mob-panel-bg) !important;
        border: 2px solid var(--mob-panel-border) !important;
      }
      .navbar-main .nav-link-custom:not(.uis-lang-toggle) {
        background: var(--mob-item-bg) !important;
        color: var(--mob-item-text) !important;
        border: 1.5px solid var(--mob-panel-border) !important;
      }
      .navbar-main .nav-link-custom:not(.uis-lang-toggle) i {
        color: var(--mob-item-text) !important;
      }
      .navbar-main .nav-link-custom:not(.uis-lang-toggle):hover,
      .navbar-main .nav-link-custom:not(.uis-lang-toggle).active,
      .navbar-main .show > .nav-link-custom:not(.uis-lang-toggle) {
        background: var(--mob-act-bg) !important;
        color: var(--mob-act-text) !important;
        border-color: var(--mob-act-bg) !important;
      }
      .navbar-main .nav-link-custom:not(.uis-lang-toggle):hover i,
      .navbar-main .nav-link-custom:not(.uis-lang-toggle).active i,
      .navbar-main .show > .nav-link-custom:not(.uis-lang-toggle) i {
        color: var(--mob-act-text) !important;
      }
      .navbar-main .dropdown-menu-custom {
        background: var(--mob-dd-bg) !important;
        border-color: var(--mob-panel-border) !important;
      }
      .navbar-main .dropdown-item-custom {
        background: var(--mob-dd-bg) !important;
        color: var(--mob-dd-text) !important;
      }
      .navbar-main .dropdown-item-custom:hover,
      .navbar-main .dropdown-item-custom.active {
        background: var(--mob-act-bg) !important;
        color: var(--mob-act-text) !important;
      }
    }
    .btn-portal-nav {
      background: var(--hdr-log-bg) !important;
      color: var(--hdr-log-text) !important;
    }
    .btn-portal-nav:hover {
      background: var(--hdr-log-bg) !important;
      color: var(--hdr-log-text) !important;
      opacity: 0.88 !important;
    }
    #dropdownLangSelect.uis-lang-toggle,
    .uis-lang-toggle {
      background: var(--hdr-lang-bg) !important;
      color: var(--hdr-lang-text) !important;
      text-shadow: none !important;
    }
    #dropdownLangSelect.uis-lang-toggle span,
    #dropdownLangSelect.uis-lang-toggle font,
    #dropdownLangSelect.uis-lang-toggle i,
    .uis-lang-toggle i,
    .uis-lang-toggle span,
    .uis-lang-toggle font,
    .uis-lang-toggle .uis-lang-name {
      color: var(--hdr-lang-text) !important;
      text-shadow: none !important;
    }
    #dropdownLangSelect.uis-lang-toggle:hover,
    #dropdownLangSelect.uis-lang-toggle:focus,
    .show > #dropdownLangSelect.uis-lang-toggle,
    .uis-lang-toggle:hover,
    .uis-lang-toggle:focus,
    .show > .uis-lang-toggle {
      background: var(--hdr-lang-bg) !important;
      color: var(--hdr-lang-text) !important;
      opacity: 0.88 !important;
    }
    #dropdownLangSelect.uis-lang-toggle:hover span,
    #dropdownLangSelect.uis-lang-toggle:hover font,
    #dropdownLangSelect.uis-lang-toggle:hover i,
    .show > #dropdownLangSelect.uis-lang-toggle span,
    .show > #dropdownLangSelect.uis-lang-toggle font,
    .show > #dropdownLangSelect.uis-lang-toggle i,
    .uis-lang-toggle:hover i,
    .show > .uis-lang-toggle i,
    .uis-lang-toggle:hover .uis-lang-name,
    .show > .uis-lang-toggle .uis-lang-name {
      color: var(--hdr-lang-text) !important;
    }
    /* Hero Header Dinamis mengikuti tema */
    .akademik-hero {
      border-bottom: 3px solid var(--accent-custom, #f9dc4b) !important;
    }
    .akademik-hero .badge {
      background: var(--accent-custom, #f9dc4b) !important;
      border-color: var(--accent-custom, #f9dc4b) !important;
    }
    .akademik-hero .breadcrumb-custom a:hover,
    .akademik-hero .breadcrumb-custom .active,
    .akademik-hero .breadcrumb-custom span.active {
      color: var(--accent-custom, #f9dc4b) !important;
    }
    .footer-main {
      background: var(--ftr-bg) !important;
      color: var(--ftr-text) !important;
      border-top: 4px solid var(--ftr-border) !important;
    }
    .footer-heading {
      color: var(--ftr-head) !important;
    }
    .footer-desc, .footer-contact-text, .footer-contact-text strong, .footer-bottom, .footer-bottom span, .footer-bottom a {
      color: var(--ftr-text) !important;
    }
    .footer-links a {
      color: var(--ftr-link) !important;
    }
    .footer-links a:hover {
      color: var(--ftr-link-hov) !important;
    }
    .footer-social a {
      background: var(--ftr-soc-bg) !important;
      color: var(--ftr-soc-txt) !important;
      border-color: var(--ftr-soc-bg) !important;
    }
  </style>
</head>

<body>

<!-- ═══════════════════════════════════════════════
     TOPBAR — MARQUEE & SOSMED
═══════════════════════════════════════════════ -->
@include('layouts.frontend.partials.topbar')

<!-- ═══════════════════════════════════════════════
     NAVBAR HEADER UTAMA
═══════════════════════════════════════════════ -->
@include('layouts.frontend.header')

<!-- ═══════════════════════════════════════════════
     MAIN CONTENT
═══════════════════════════════════════════════ -->
@yield('content')

<!-- ═══════════════════════════════════════════════
     FOOTER
═══════════════════════════════════════════════ -->
@include('layouts.frontend.footer')

<!-- Back to Top -->
<a href="#" class="back-to-top" id="backToTop">
  <i class="bi bi-chevron-up"></i>
</a>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<!-- Swiper Slider JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
  AOS.init({
    once: true,
    duration: 400,
    offset: 20,
    delay: 0,
    disable: function() {
      return window.innerWidth < 768;
    }
  });

  const btn = document.getElementById('backToTop');
  window.addEventListener('scroll', () => {
    btn.classList.toggle('show', window.scrollY > 400);
  });
  btn.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  function toggleFaq(id) {
    const item = document.getElementById(id);
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.faq-item').forEach(f => f.classList.remove('open'));
    if (!isOpen) item.classList.add('open');
  }
</script>

<!-- ═══════════════════════════════════════════════
     GOOGLE TRANSLATE MULTI-LANGUAGE SYSTEM
═══════════════════════════════════════════════ -->
<div id="google_translate_element" style="display:none; position:absolute; left:-9999px; top:-9999px;"></div>

@php
  $includedCodes = (isset($bahasaList) && $bahasaList->count() > 0)
      ? $bahasaList->pluck('kode')->implode(',')
      : 'id,en,ar,zh-CN,nl,tl,fr,de,hi,it,ko,ja';
@endphp

<script type="text/javascript">
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'id',
      includedLanguages: '{{ $includedCodes }}',
      autoDisplay: false
    }, 'google_translate_element');
  }

  function getCookie(name) {
    var match = document.cookie.match(new RegExp('(^|;\\s*)(' + name + ')=([^;]*)'));
    return match ? decodeURIComponent(match[3]) : null;
  }

  function clearGoogTransCookie() {
    var hostname = window.location.hostname;
    document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
    document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=" + hostname;
    var domainParts = hostname.split('.');
    while (domainParts.length > 1) {
      document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=." + domainParts.join('.');
      domainParts.shift();
    }
  }

  function setGoogTransCookie(langCode) {
    var val = '/id/' + langCode;
    var hostname = window.location.hostname;
    document.cookie = "googtrans=" + val + "; path=/;";
    document.cookie = "googtrans=" + val + "; path=/; domain=" + hostname;
    var domainParts = hostname.split('.');
    if (domainParts.length > 1) {
      document.cookie = "googtrans=" + val + "; path=/; domain=." + domainParts.slice(-2).join('.');
    }
  }

  function updateActiveLangUI(langCode, langName, flagUrl) {
    var nameEl = document.getElementById('uisCurrentName');
    var shortEl = document.getElementById('uisCurrentShort');
    var flagImgEl = document.getElementById('uisCurrentFlagImg');

    if (nameEl) nameEl.textContent = langName;
    if (shortEl) {
      var shortName = langName.indexOf(' ') !== -1 ? langName.split(' ')[1] : langName;
      shortEl.textContent = shortName;
    }
    if (flagImgEl && flagUrl) {
      flagImgEl.src = flagUrl;
    }

    document.querySelectorAll('.uis-lang-item').forEach(function(item) {
      item.classList.remove('active-lang');
    });
    document.querySelectorAll('.uis-check-icon').forEach(function(icon) {
      icon.classList.add('d-none');
    });

    var activeItem = document.querySelector('.uis-lang-item[data-code="' + langCode + '"]');
    if (activeItem) {
      activeItem.classList.add('active-lang');
      var checkIcon = document.getElementById('check-lang-' + langCode);
      if (checkIcon) checkIcon.classList.remove('d-none');
    }
  }

  function uisChangeLanguage(langCode, langName, flagUrl) {
    if (langCode === 'id') {
      clearGoogTransCookie();
      localStorage.setItem('uis_selected_lang', 'id');
      localStorage.setItem('uis_selected_lang_name', 'Bahasa Indonesia');
      localStorage.setItem('uis_selected_lang_flag', flagUrl || '{{ asset('assets/img/flags/id.png') }}');
      
      var combo = document.querySelector('.goog-te-combo');
      if (combo) {
        combo.value = 'id';
        combo.dispatchEvent(new Event('change'));
      }
      setTimeout(function() {
        window.location.reload();
      }, 150);
      return;
    }

    setGoogTransCookie(langCode);
    localStorage.setItem('uis_selected_lang', langCode);
    localStorage.setItem('uis_selected_lang_name', langName);
    localStorage.setItem('uis_selected_lang_flag', flagUrl);

    var combo = document.querySelector('.goog-te-combo');
    if (combo) {
      combo.value = langCode;
      combo.dispatchEvent(new Event('change'));
      updateActiveLangUI(langCode, langName, flagUrl);
    } else {
      window.location.reload();
    }
  }

  // Restore active language selection UI on load
  document.addEventListener('DOMContentLoaded', function() {
    var savedCode = localStorage.getItem('uis_selected_lang');
    var savedName = localStorage.getItem('uis_selected_lang_name');
    var savedFlag = localStorage.getItem('uis_selected_lang_flag');

    var googCookie = getCookie('googtrans');
    if (googCookie) {
      var parts = googCookie.split('/');
      var currentCookieLang = parts[parts.length - 1];
      if (currentCookieLang && currentCookieLang !== 'id') {
        savedCode = currentCookieLang;
      } else if (currentCookieLang === 'id') {
        savedCode = 'id';
      }
    }

    if (savedCode) {
      var item = document.querySelector('.uis-lang-item[data-code="' + savedCode + '"]');
      if (item) {
        var flag = item.getAttribute('data-flag') || savedFlag;
        var name = item.getAttribute('data-name') || savedName || savedCode;
        updateActiveLangUI(savedCode, name, flag);
      }
    }
  });
</script>
<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" defer></script>

@auth
<!-- ══════════════════════════════════════════════════════════════
     ADMIN LIVE SYNC (Hanya aktif saat admin login, non-intrusif)
══════════════════════════════════════════════════════════════ -->
<script>
(function() {
  var initialVersion = null;
  var hasNotified = false;
  var POLL_INTERVAL_MS = 60000; // 60 detik (hanya saat admin login & tab aktif)

  function showUpdateBanner(source) {
    if (hasNotified) return;
    hasNotified = true;

    var badge = document.getElementById('webtfLiveSyncBadge');
    if (badge) return;

    badge = document.createElement('div');
    badge.id = 'webtfLiveSyncBadge';
    badge.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:999999;background:#000000;color:#ffffff;padding:10px 16px;border-radius:50px;box-shadow:0 12px 35px rgba(0,0,0,0.45);border:2px solid #f9dc4b;display:flex;align-items:center;gap:10px;font-family:\'Plus Jakarta Sans\',sans-serif;font-size:13px;font-weight:600;';
    badge.innerHTML =
      '<i class="bi bi-bell-fill text-warning"></i>' +
      '<span>Ada konten baru</span>' +
      '<button type="button" id="webtfLiveReloadBtn" style="background:#f9dc4b;color:#000000;border:none;border-radius:20px;padding:4px 12px;font-size:12px;font-weight:700;cursor:pointer;">Muat Ulang</button>' +
      '<button type="button" id="webtfLiveCloseBtn" aria-label="Tutup" style="background:transparent;color:#ffffff;border:none;font-size:16px;line-height:1;cursor:pointer;padding:0 4px;">&times;</button>';
    document.body.appendChild(badge);

    var reloadBtn = document.getElementById('webtfLiveReloadBtn');
    if (reloadBtn) {
      reloadBtn.addEventListener('click', function() {
        window.location.reload();
      });
    }
    var closeBtn = document.getElementById('webtfLiveCloseBtn');
    if (closeBtn) {
      closeBtn.addEventListener('click', function() {
        badge.remove();
      });
    }
  }

  // 1. BroadcastChannel API: Lintas tab di browser admin (tanpa beban server)
  if ('BroadcastChannel' in window) {
    try {
      var liveChannel = new BroadcastChannel('webtf_realtime_sync');
      liveChannel.onmessage = function(ev) {
        if (ev && ev.data && ev.data.type === 'CONTENT_UPDATED') {
          showUpdateBanner('BroadcastChannel');
        }
      };
    } catch(e) {}
  }

  // 2. LocalStorage Event: Fallback lintas jendela admin
  window.addEventListener('storage', function(e) {
    if (e.key === 'webtf_live_version') {
      showUpdateBanner('LocalStorage');
    }
  });

  // 3. Pengecekan berkala ringan (60 detik, hanya saat tab aktif & admin login)
  var liveVersionUrl = '{{ route("api.live-version") }}';
  function checkLivePulse() {
    if (hasNotified || document.hidden) return;
    fetch(liveVersionUrl + '?_t=' + Date.now(), {
      cache: 'no-store',
      headers: { 'Cache-Control': 'no-cache, no-store' }
    })
    .then(function(res) {
      if (!res.ok) throw new Error('Network error');
      return res.json();
    })
    .then(function(data) {
      if (!data || typeof data.version === 'undefined') return;
      var serverVer = parseInt(data.version, 10);
      if (initialVersion === null) {
        initialVersion = serverVer;
      } else if (serverVer > initialVersion) {
        showUpdateBanner('ServerPulse');
      }
    })
    .catch(function() {});
  }

  checkLivePulse();
  setInterval(checkLivePulse, POLL_INTERVAL_MS);
})();
</script>
@endauth

@stack('scripts')

</body>
</html>
