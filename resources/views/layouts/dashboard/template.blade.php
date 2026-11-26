<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="referrer" content="strict-origin-when-cross-origin">

    <title>Dashboard Portal — Teknik Informatika (UIS)</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/logouis.png') }}" rel="icon" type="image/png">
    <link href="{{ asset('assets/img/logouis.png') }}" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    {{--  datatables CSS  --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.0.1/css/buttons.bootstrap5.css">

    @stack('styles')

    <style>
        :root {
            --uis-purple: #000000;
            --uis-purple-dark: #000000;
            --uis-orange: #f9dc4b;
            --uis-orange-dark: #f9dc4b;
        }
        html, body {
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            outline: none !important;
        }
        /* Header — Solid Primary Kuning #f9dc4b & Secondary Hitam #000000 (100% Opacity) */
        #header, .header {
            background-color: #f9dc4b !important;
            opacity: 1 !important;
            height: 78px !important;
            padding: 14px 20px 12px 20px !important;
            top: -2px !important;
            margin-top: -2px !important;
            border: none !important;
            border-top: none !important;
            border-bottom: none !important;
            outline: none !important;
            box-shadow: 0 -8px 0 0 #f9dc4b, 0 2px 12px rgba(0, 0, 0, 0.08) !important;
        }
        .header .logo span {
            color: #ffffff !important;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.35);
            font-weight: 800;
            letter-spacing: 0.5px;
        }
        .header .toggle-sidebar-btn {
            color: #ffffff !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.35);
        }
        .header .toggle-sidebar-btn:hover {
            color: #ffffff !important;
        }
        .header .nav-profile {
            color: #ffffff !important;
        }
        .header .nav-profile span {
            color: #ffffff !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.35);
            font-weight: 700;
        }
        .header .nav-profile:hover span {
            color: #ffffff !important;
        }
        .header .nav-icon {
            color: #ffffff !important;
        }
        .header .nav-icon:hover {
            color: #ffffff !important;
        }
        .sidebar {
            background-color: #ffffff !important;
            opacity: 1 !important;
        }
        .sidebar-nav .nav-link {
            background: #ffffff;
            color: #000000;
            opacity: 1 !important;
        }
        .sidebar-nav .nav-link:not(.collapsed) {
            background: #f9dc4b;
            color: #000000;
            opacity: 1 !important;
        }
        .sidebar-nav .nav-link:not(.collapsed) i {
            color: #000000;
        }
        .sidebar-nav .nav-content a.active {
            color: #000000;
            background: #f9dc4b;
            font-weight: 700;
        }
        .sidebar-nav .nav-content a.active i {
            background-color: #000000;
        }
        .sidebar-nav .nav-link:hover {
            color: #f9dc4b;
            background: #000000;
            opacity: 1 !important;
        }
        .sidebar-nav .nav-link:hover i {
            color: #f9dc4b;
        }
        .btn-primary,
        .btn-primary.text-white,
        .btn-primary.text-dark {
            background: #000000 !important;
            background-color: #000000 !important;
            border-color: #000000 !important;
            color: #f9dc4b !important;
        }
        .btn-primary i,
        .btn-primary span:not(.badge),
        .btn-primary font {
            color: #f9dc4b !important;
        }
        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:active,
        .btn-primary.text-white:hover,
        .btn-primary.text-dark:hover {
            background: #f9dc4b !important;
            background-color: #f9dc4b !important;
            border-color: #f9dc4b !important;
            color: #000000 !important;
        }
        .btn-primary:hover i,
        .btn-primary:hover span:not(.badge),
        .btn-primary:hover font,
        .btn-primary:focus i,
        .btn-primary:focus span:not(.badge),
        .btn-primary:focus font,
        .btn-primary:active i,
        .btn-primary:active span:not(.badge),
        .btn-primary:active font {
            color: #000000 !important;
        }
        .btn-outline-primary {
            color: #000000 !important;
            border-color: #000000 !important;
            background-color: transparent !important;
        }
        .btn-outline-primary:hover,
        .btn-outline-primary:focus,
        .btn-outline-primary:active {
            background: #000000 !important;
            background-color: #000000 !important;
            border-color: #000000 !important;
            color: #f9dc4b !important;
        }
        .btn-outline-primary:hover i,
        .btn-outline-primary:hover span:not(.badge),
        .btn-outline-primary:hover font,
        .btn-outline-primary:focus i,
        .btn-outline-primary:focus span:not(.badge),
        .btn-outline-primary:focus font {
            color: #f9dc4b !important;
        }
        .btn-warning,
        .btn-warning.text-dark,
        .btn-warning.text-white {
            background: #f9dc4b !important;
            background-color: #f9dc4b !important;
            border-color: #f9dc4b !important;
            color: #000000 !important;
        }
        .btn-warning i,
        .btn-warning span:not(.badge),
        .btn-warning font {
            color: #000000 !important;
        }
        .btn-warning:hover,
        .btn-warning:focus,
        .btn-warning:active,
        .btn-warning.text-dark:hover,
        .btn-warning.text-dark:focus,
        .btn-warning.text-white:hover,
        .btn-warning.text-white:focus {
            background: #000000 !important;
            background-color: #000000 !important;
            border-color: #000000 !important;
            color: #f9dc4b !important;
        }
        .btn-warning:hover i,
        .btn-warning:hover span:not(.badge),
        .btn-warning:hover font,
        .btn-warning:focus i,
        .btn-warning:focus span:not(.badge),
        .btn-warning:focus font,
        .btn-warning:active i,
        .btn-warning:active span:not(.badge),
        .btn-warning:active font {
            color: #f9dc4b !important;
        }
        .btn-outline-warning:hover,
        .btn-outline-warning:focus,
        .btn-outline-warning:active {
            background: #f9dc4b !important;
            background-color: #f9dc4b !important;
            border-color: #f9dc4b !important;
            color: #000000 !important;
        }
        .btn-outline-warning:hover i,
        .btn-outline-warning:hover span:not(.badge),
        .btn-outline-warning:hover font {
            color: #000000 !important;
        }
        .btn-dark:hover,
        .btn-dark:focus,
        .btn-dark:active {
            background: #000000 !important;
            background-color: #000000 !important;
            border-color: #000000 !important;
            color: #f9dc4b !important;
        }
        .btn-dark:hover i,
        .btn-dark:hover span:not(.badge),
        .btn-dark:hover font {
            color: #f9dc4b !important;
        }
        .btn[style*="background: #000000"]:hover,
        .btn[style*="background:#000000"]:hover,
        .btn[style*="background-color: #000000"]:hover,
        .btn[style*="background-color:#000000"]:hover {
            background: #f9dc4b !important;
            background-color: #f9dc4b !important;
            color: #000000 !important;
        }
        .btn[style*="background: #000000"]:hover i,
        .btn[style*="background:#000000"]:hover i,
        .btn[style*="background-color: #000000"]:hover i,
        .btn[style*="background-color:#000000"]:hover i,
        .btn[style*="background: #000000"]:hover span:not(.badge),
        .btn[style*="background:#000000"]:hover span:not(.badge),
        .btn[style*="background-color: #000000"]:hover span:not(.badge),
        .btn[style*="background-color:#000000"]:hover span:not(.badge) {
            color: #000000 !important;
        }
        .btn[style*="background: #f9dc4b"]:hover,
        .btn[style*="background:#f9dc4b"]:hover,
        .btn[style*="background-color: #f9dc4b"]:hover,
        .btn[style*="background-color:#f9dc4b"]:hover {
            background: #000000 !important;
            background-color: #000000 !important;
            color: #f9dc4b !important;
        }
        .btn[style*="background: #f9dc4b"]:hover i,
        .btn[style*="background:#f9dc4b"]:hover i,
        .btn[style*="background-color: #f9dc4b"]:hover i,
        .btn[style*="background-color:#f9dc4b"]:hover i,
        .btn[style*="background: #f9dc4b"]:hover span:not(.badge),
        .btn[style*="background:#f9dc4b"]:hover span:not(.badge),
        .btn[style*="background-color: #f9dc4b"]:hover span:not(.badge),
        .btn[style*="background-color:#f9dc4b"]:hover span:not(.badge) {
            color: #f9dc4b !important;
        }
        .pagetitle h1 {
            color: #000000;
        }
        .card-title {
            color: #000000;
        }
        .back-to-top {
            background: #000000;
        }
        .back-to-top:hover {
            background: #f9dc4b;
        }

        /* ─── Modern DataTables 2 & Bootstrap 5 Alignment & Styling ─── */
        div.dt-container div.dt-layout-row {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            flex-wrap: wrap !important;
            gap: 12px !important;
            margin-bottom: 14px !important;
        }
        div.dt-container div.dt-layout-row:last-child {
            margin-top: 14px !important;
            margin-bottom: 0 !important;
            padding-top: 12px !important;
            border-top: 1px solid #f1f5f9 !important;
        }
        div.dt-container div.dt-layout-start {
            display: flex !important;
            align-items: center !important;
            flex-wrap: wrap !important;
            gap: 10px !important;
        }
        div.dt-container div.dt-layout-end {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            flex-wrap: wrap !important;
            gap: 10px !important;
        }
        div.dt-container div.dt-info {
            color: #64748b !important;
            font-size: 13.5px !important;
            font-weight: 500 !important;
            padding: 0 !important;
        }
        div.dt-container div.dt-search {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
        }
        div.dt-container div.dt-search input {
            border-radius: 50px !important;
            padding: 6px 16px !important;
            border: 1.5px solid #e2e8f0 !important;
            font-size: 13.5px !important;
            outline: none !important;
            transition: all 0.2s ease !important;
        }
        div.dt-container div.dt-search input:focus {
            border-color: #000000 !important;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.08) !important;
        }
        div.dt-container div.dt-length select {
            border-radius: 8px !important;
            border: 1.5px solid #e2e8f0 !important;
            padding: 5px 12px !important;
            font-size: 13px !important;
        }
        div.dt-container div.dt-paging ul.pagination {
            margin: 0 !important;
            display: flex !important;
            gap: 4px !important;
            align-items: center !important;
        }
        div.dt-container div.dt-paging .page-item .page-link {
            border-radius: 8px !important;
            padding: 6px 13px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            color: #334155 !important;
            border: 1px solid #e2e8f0 !important;
            background: #ffffff !important;
            transition: all 0.2s ease !important;
        }
        div.dt-container div.dt-paging .page-item.active .page-link {
            background-color: #000000 !important;
            border-color: #000000 !important;
            color: #f9dc4b !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15) !important;
        }
        div.dt-container div.dt-paging .page-item.disabled .page-link {
            color: #94a3b8 !important;
            background-color: #f8fafc !important;
            border-color: #e2e8f0 !important;
            opacity: 0.6 !important;
        }
        div.dt-container div.dt-paging .page-item .page-link:hover:not(.disabled) {
            background-color: #f9dc4b !important;
            color: #000000 !important;
            border-color: #f9dc4b !important;
        }
        /* Buttons Styling */
        div.dt-container div.dt-buttons .btn {
            border-radius: 6px !important;
            font-size: 12.5px !important;
            font-weight: 600 !important;
            padding: 5px 12px !important;
            margin-right: 4px !important;
            background: #ffffff !important;
            color: #0f172a !important;
            border: 1px solid #cbd5e1 !important;
        }
        div.dt-container div.dt-buttons .btn:hover {
            background: #f1f5f9 !important;
            color: #000000 !important;
        }

        /* Fallback for DataTables 1.x classes */
        .dataTables_wrapper .dataTables_info {
            float: left !important;
            color: #64748b !important;
            font-size: 13.5px !important;
            padding-top: 8px !important;
        }
        .dataTables_wrapper .dataTables_paginate {
            float: right !important;
            text-align: right !important;
            margin: 0 !important;
        }
        .dataTables_wrapper::after {
            content: "" !important;
            display: table !important;
            clear: both !important;
        }
    </style>
</head>

<body>
    @include('layouts.dashboard.header')
    @include('layouts.dashboard.sidebar')


    <main id="main" class="main">
        @include('sweetalert::alert')

        @yield('content')

    </main>

    @include('layouts.dashboard.footer')



    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/chart.js/chart.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/echarts/echarts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/quill/quill.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
    <script src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>

    <!-- Template Main JS File -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    {{-- jQuery & DataTables JS (Required for all Admin DataTables) --}}
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.1/js/dataTables.buttons.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.bootstrap5.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.print.min.js"></script>
    <script src="{{ asset('vendor/datatables/buttons.server-side.js') }}"></script>
    <script>
        // Konsistensi Bahasa Indonesia untuk seluruh DataTables di Dashboard Admin
        (function () {
            const dtIndonesian = {
                emptyTable: "Tidak ada data yang tersedia pada tabel ini",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 entri",
                infoFiltered: "(disaring dari _MAX_ total entri)",
                lengthMenu: "Tampilkan _MENU_ entri",
                loadingRecords: "Memuat...",
                processing: "Memproses...",
                search: "Cari:",
                zeroRecords: "Tidak ditemukan data yang sesuai",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            };
            if (typeof DataTable !== 'undefined' && DataTable.defaults) {
                Object.assign(DataTable.defaults.language, dtIndonesian);
            }
            if (typeof jQuery !== 'undefined' && jQuery.fn && jQuery.fn.dataTable) {
                jQuery.extend(true, jQuery.fn.dataTable.defaults, { language: dtIndonesian });
            }
        })();
    </script>

    {{-- SweetAlert2 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Global SweetAlert2 Handlers --}}
    <script>
        // Global Logout Confirmation with SweetAlert2
        window.confirmLogout = function (e, url) {
            if (e) e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: 'Apakah Anda yakin ingin keluar dari sistem?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#000000',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="bi bi-box-arrow-right me-1"></i> Ya, Keluar',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-4 shadow-lg border-0',
                    confirmButton: 'px-4 py-2 rounded-3 fw-semibold',
                    cancelButton: 'px-4 py-2 rounded-3 fw-semibold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url || "{{ route('logout') }}";
                }
            });
            return false;
        };

        // Intercept DataTables & Form Deletions with SweetAlert2
        $(document).on('submit', 'form', function (e) {
            const form = this;
            const isDelete = $(form).find('input[name="_method"][value="DELETE"]').length > 0;
            const onsubmitAttr = form.getAttribute('onsubmit') || '';
            const hasConfirm = onsubmitAttr.includes('confirm');
            
            if ((isDelete || hasConfirm) && !form.dataset.swalConfirmed) {
                e.preventDefault();
                e.stopImmediatePropagation();

                let title = 'Apakah Anda yakin?';
                let text = 'Data yang dihapus tidak dapat dikembalikan!';

                // Extract custom message if present in onsubmit="return confirm('...')"
                const match = onsubmitAttr.match(/confirm\(['"](.*?)['"]\)/);
                if (match && match[1]) {
                    title = match[1];
                }

                Swal.fire({
                    title: title,
                    text: text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="bi bi-trash-fill me-1"></i> Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-4 shadow-lg border-0',
                        confirmButton: 'px-4 py-2 rounded-3 fw-semibold',
                        cancelButton: 'px-4 py-2 rounded-3 fw-semibold'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.dataset.swalConfirmed = 'true';
                        form.removeAttribute('onsubmit');
                        form.submit();
                    }
                });

                return false;
            }
        });
    </script>

    <!-- TinyMCE CDN & Global Initialization -->
    <script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof tinymce !== 'undefined') {
                const selector = 'textarea.tinymce-editor, textarea.tinymce, textarea#content, textarea#deskripsi, textarea#sambutan_dekan, textarea#answer, textarea#jawaban, textarea#sejarah, textarea#visi, textarea#misi, textarea#deskripsi_profil_1, textarea#deskripsi_profil_2';
                
                document.querySelectorAll(selector).forEach(function (el) {
                    if (!tinymce.get(el.id || el)) {
                        tinymce.init({
                            target: el,
                            height: 380,
                            menubar: false,
                            plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table wordcount quickbars',
                            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | table link image | removeformat | code fullscreen',
                            quickbars_selection_toolbar: 'bold italic underline | link',
                            quickbars_image_toolbar: 'alignleft aligncenter alignright | imageoptions',
                            contextmenu: 'link image table',
                            image_title: true,
                            image_caption: true,
                            image_description: true,
                            image_dimensions: true,
                            image_advtab: true,
                            image_class_list: [
                                { title: 'Responsive Penuh (Default)', value: 'img-fluid rounded' },
                                { title: 'Dengan Bayangan (Shadow)', value: 'img-fluid rounded shadow-sm' },
                                { title: 'Gambar Penuh / Lebar (100%)', value: 'img-fluid w-100 rounded' },
                                { title: 'Normal / Asli', value: '' }
                            ],
                            content_style: 'body { font-family: Plus Jakarta Sans, Arial, sans-serif; font-size: 14px; line-height: 1.6; color: #1e293b; padding: 12px; } img { max-width: 100%; height: auto; border-radius: 8px; } figure.image { display: inline-block; border: 1px dashed #cbd5e1; background: #f8fafc; padding: 8px; margin: 14px auto; border-radius: 10px; max-width: 100%; text-align: center; } figure.image img { display: block; margin: 0 auto 6px auto; max-width: 100%; height: auto; border-radius: 6px; } figure.image figcaption { font-size: 13px; color: #475569; font-weight: 500; font-style: italic; text-align: center; padding: 4px 8px; background: #ffffff; border-radius: 4px; border: 1px solid #e2e8f0; min-height: 22px; }',
                            automatic_uploads: true,
                            file_picker_types: 'image',
                            images_upload_handler: function (blobInfo, progress) {
                                return new Promise((resolve, reject) => {
                                    if (blobInfo.blob().size > 20 * 1024 * 1024) {
                                        reject('Ukuran file gambar maksimal 20 MB.');
                                        return;
                                    }

                                    const xhr = new XMLHttpRequest();
                                    xhr.withCredentials = false;
                                    xhr.open('POST', '{{ route("news.upload-image") }}');
                                    xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');

                                    xhr.upload.onprogress = (e) => {
                                        if (e.lengthComputable) {
                                            progress(e.loaded / e.total * 100);
                                        }
                                    };

                                    xhr.onload = () => {
                                        if (xhr.status === 403 || xhr.status === 419) {
                                            reject({ message: 'Sesi berakhir atau CSRF token invalid. Silakan muat ulang halaman.', remove: true });
                                            return;
                                        }
                                        if (xhr.status === 422) {
                                            try {
                                                const json = JSON.parse(xhr.responseText);
                                                const msg = json.message || (json.errors && Object.values(json.errors).flat().join(' ')) || 'Validasi gagal: Ukuran file melebihi 20 MB.';
                                                reject(msg);
                                            } catch (e) {
                                                reject('Validasi upload gagal: Maksimal 20 MB.');
                                            }
                                            return;
                                        }
                                        if (xhr.status < 200 || xhr.status >= 300) {
                                            reject('Gagal upload gambar. HTTP Error: ' + xhr.status);
                                            return;
                                        }
                                        try {
                                            const json = JSON.parse(xhr.responseText);
                                            if (!json || typeof json.location !== 'string') {
                                                reject('Respon server tidak valid.');
                                                return;
                                            }
                                            resolve(json.location);
                                        } catch (e) {
                                            reject('Respon server error: ' + e.message);
                                        }
                                    };

                                    xhr.onerror = () => {
                                        reject('Gagal koneksi ke server saat mengunggah gambar.');
                                    };

                                    const formData = new FormData();
                                    formData.append('file', blobInfo.blob(), blobInfo.filename());
                                    xhr.send(formData);
                                });
                            },
                            file_picker_callback: function (cb, value, meta) {
                                if (meta.filetype !== 'image') return;

                                const input = document.createElement('input');
                                input.setAttribute('type', 'file');
                                input.setAttribute('accept', 'image/*');

                                input.addEventListener('change', (e) => {
                                    const file = e.target.files[0];
                                    if (!file) return;

                                    if (file.size > 20 * 1024 * 1024) {
                                        if (typeof Swal !== 'undefined') {
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Ukuran Gambar Terlalu Besar',
                                                text: 'Ukuran file gambar "' + file.name + '" melebihi batas maksimal 20 MB.',
                                                confirmButtonColor: '#000000'
                                            });
                                        } else {
                                            alert('Ukuran file gambar maksimal 20 MB.');
                                        }
                                        return;
                                    }

                                    const nameWithoutExt = file.name.substring(0, file.name.lastIndexOf('.')) || file.name;
                                    const cleanTitle = nameWithoutExt.replace(/[-_]+/g, ' ').trim();

                                    // Upload langsung ke server melalui AJAX agar URL gambar langsung menjadi URL storage permanen
                                    const formData = new FormData();
                                    formData.append('file', file);

                                    let swalLoading = false;
                                    if (typeof Swal !== 'undefined') {
                                        swalLoading = true;
                                        Swal.fire({
                                            title: 'Mengunggah Gambar...',
                                            text: 'Sedang memproses "' + file.name + '" ke server...',
                                            allowOutsideClick: false,
                                            didOpen: () => { Swal.showLoading(); }
                                        });
                                    }

                                    const xhr = new XMLHttpRequest();
                                    xhr.open('POST', '{{ route("news.upload-image") }}');
                                    xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');

                                    xhr.onload = () => {
                                        if (swalLoading && typeof Swal !== 'undefined') {
                                            Swal.close();
                                        }
                                        if (xhr.status === 200) {
                                            try {
                                                const json = JSON.parse(xhr.responseText);
                                                if (json && json.location) {
                                                    cb(json.location, {
                                                        title: cleanTitle,
                                                        alt: cleanTitle,
                                                        caption: true
                                                    });
                                                    return;
                                                }
                                            } catch (err) {}
                                        }

                                        let errMsg = 'Gagal mengunggah gambar ke server.';
                                        try {
                                            const json = JSON.parse(xhr.responseText);
                                            if (json.message) errMsg = json.message;
                                            else if (json.error) errMsg = json.error;
                                            else if (json.errors) errMsg = Object.values(json.errors).flat().join(' ');
                                        } catch (e) {}

                                        if (typeof Swal !== 'undefined') {
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Upload Gagal',
                                                text: errMsg,
                                                confirmButtonColor: '#000000'
                                            });
                                        } else {
                                            alert(errMsg);
                                        }
                                    };

                                    xhr.onerror = () => {
                                        if (swalLoading && typeof Swal !== 'undefined') Swal.close();
                                        alert('Terjadi kesalahan koneksi saat mengunggah gambar.');
                                    };

                                    xhr.send(formData);
                                });

                                input.click();
                            }
                        });
                    }
                });

                // Fungsi proteksi enkripsi base64 untuk menghindari blokir WAF / ModSecurity LiteSpeed 403 Forbidden
                function uisProtectHtmlFromWaf(targetForm) {
                    if (!targetForm) return;
                    const textareas = targetForm.querySelectorAll('textarea#content, textarea.tinymce-editor, textarea.tinymce, textarea#description');
                    textareas.forEach(function (ta) {
                        if (ta && ta.value && !ta.value.startsWith('B64_SAFE:')) {
                            try {
                                const raw = ta.value;
                                const b64 = btoa(encodeURIComponent(raw).replace(/%([0-9A-F]{2})/g, function (match, p1) {
                                    return String.fromCharCode('0x' + p1);
                                }));
                                ta.value = 'B64_SAFE:' + b64;
                            } catch (err) {}
                        }
                    });
                }

                // Pastikan seluruh gambar di TinyMCE terunggah ke server sebelum form dikirim
                document.querySelectorAll('form').forEach(function (form) {
                    form.addEventListener('submit', function (e) {
                        if (typeof tinymce === 'undefined') return;

                        const formEditors = tinymce.editors.filter(function (ed) {
                            return form.contains(ed.getElement());
                        });

                        if (formEditors.length === 0) return;

                        let hasPendingUploads = false;
                        formEditors.forEach(function (ed) {
                            const content = ed.getContent({ format: 'raw' });
                            if (content.indexOf('data:image/') !== -1 || content.indexOf('blob:') !== -1) {
                                hasPendingUploads = true;
                            }
                        });

                        if (hasPendingUploads) {
                            e.preventDefault();
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    title: 'Memproses Gambar...',
                                    text: 'Sedang mengunggah gambar konten ke server...',
                                    allowOutsideClick: false,
                                    didOpen: () => { Swal.showLoading(); }
                                });
                            }

                            Promise.all(formEditors.map(function (ed) {
                                return ed.uploadImages();
                            })).then(function () {
                                if (typeof Swal !== 'undefined') Swal.close();
                                tinymce.triggerSave();
                                uisProtectHtmlFromWaf(form);
                                form.submit();
                            }).catch(function (err) {
                                if (typeof Swal !== 'undefined') Swal.close();
                                console.error('Gagal mengunggah gambar:', err);
                                tinymce.triggerSave();
                                uisProtectHtmlFromWaf(form);
                                form.submit();
                            });
                        } else {
                            tinymce.triggerSave();
                            uisProtectHtmlFromWaf(form);
                        }
                    });
                });
            }
        });

        // ── Realtime Frontend Synchronization ──────────────────────
        function notifyFrontendLiveUpdate() {
            const timestamp = Date.now();
            if ('BroadcastChannel' in window) {
                try {
                    const bc = new BroadcastChannel('webtf_realtime_sync');
                    bc.postMessage({ type: 'CONTENT_UPDATED', timestamp: timestamp });
                } catch(e) {}
            }
            try {
                localStorage.setItem('webtf_live_version', timestamp.toString());
            } catch(e) {}
        }

        @if(session('success') || session('status') || session('pesan'))
            // Kirim sinyal update realtime saat admin selesai menyimpan data (redirect success)
            notifyFrontendLiveUpdate();
        @endif

        // Trigger TinyMCE save on form submit so data is always synchronized
        $(document).on('submit', 'form', function () {
            if (typeof tinymce !== 'undefined') {
                tinymce.triggerSave();
            }
            if (typeof uisProtectHtmlFromWaf === 'function') {
                uisProtectHtmlFromWaf(this);
            }
            notifyFrontendLiveUpdate();
        });

        // Trigger saat ada AJAX admin berhasil (toggle status, delete row ajax, dll.)
        $(document).ajaxSuccess(function (event, xhr, settings) {
            if (settings && (settings.type === 'POST' || settings.type === 'PUT' || settings.type === 'DELETE' || settings.type === 'PATCH')) {
                notifyFrontendLiveUpdate();
            }
        });

        // Validasi client-side global & kompresi pintar: Maksimal 20 MB (default) untuk upload file & gambar di semua form
        function showUploadWarningPopup(title, htmlMessage, plainMessage, inputEl) {
            if (inputEl) {
                inputEl.classList.add('is-invalid');
                let warnBox = inputEl.parentElement ? inputEl.parentElement.querySelector('.uis-upload-warning') : null;
                if (!warnBox && inputEl.parentElement) {
                    warnBox = document.createElement('div');
                    warnBox.className = 'uis-upload-warning alert alert-danger d-flex align-items-center gap-2 py-2 px-3 mt-2 mb-0 small fw-semibold';
                    warnBox.style.borderRadius = '10px';
                    inputEl.parentElement.appendChild(warnBox);
                }
                if (warnBox) {
                    warnBox.innerHTML = '<i class="bi bi-exclamation-triangle-fill text-danger fs-6"></i><div>' + htmlMessage + '</div>';
                    warnBox.classList.remove('d-none');
                }
            }

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: title,
                    html: htmlMessage,
                    confirmButtonText: 'Mengerti',
                    confirmButtonColor: '#000000',
                    customClass: {
                        popup: 'rounded-4 shadow-lg border-0',
                        confirmButton: 'px-4 py-2 rounded-3 fw-semibold'
                    }
                });
            } else {
                alert(plainMessage);
            }
        }

        function resetFilePreviews(inputEl) {
            const form = inputEl.closest('form') || document;
            ['#previewWrap', '#logoPreviewWrap', '#thumbnailPreviewWrap'].forEach(function (sel) {
                const el = form.querySelector(sel);
                if (el) el.classList.add('d-none');
            });
            ['#previewGrid', '#saranaFotoPreview'].forEach(function (sel) {
                const el = form.querySelector(sel);
                if (el) el.innerHTML = '';
            });
        }

        function compressLargeImageFile(file) {
            return new Promise(function (resolve) {
                // Hanya kompres gambar raster (JPG/PNG/WEBP) yang berukuran > 1.5 MB agar selalu lolos batas upload server hosting
                const isRaster = /^image\/(jpe?g|png|webp)$/i.test(file.type) || /\.(jpe?g|png|webp)$/i.test(file.name);
                if (!isRaster || file.size <= 1.5 * 1024 * 1024 || typeof DataTransfer === 'undefined') {
                    resolve(file);
                    return;
                }

                const img = new Image();
                const objUrl = URL.createObjectURL(file);
                img.onload = function () {
                    URL.revokeObjectURL(objUrl);
                    try {
                        const maxDim = 2200;
                        let w = img.naturalWidth || img.width;
                        let h = img.naturalHeight || img.height;
                        if (w > maxDim || h > maxDim) {
                            if (w > h) {
                                h = Math.round((h * maxDim) / w);
                                w = maxDim;
                            } else {
                                w = Math.round((w * maxDim) / h);
                                h = maxDim;
                            }
                        }
                        const canvas = document.createElement('canvas');
                        canvas.width = w;
                        canvas.height = h;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, w, h);

                        const outType = /^image\/png$/i.test(file.type) ? 'image/webp' : 'image/jpeg';
                        const outExt = outType === 'image/webp' ? '.webp' : '.jpg';
                        const baseName = file.name.replace(/\.[^.]+$/, '');

                        canvas.toBlob(function (blob) {
                            if (!blob || blob.size >= file.size) {
                                resolve(file);
                                return;
                            }
                            const optimizedFile = new File([blob], baseName + outExt, {
                                type: outType,
                                lastModified: Date.now()
                            });
                            resolve(optimizedFile);
                        }, outType, 0.86);
                    } catch (err) {
                        resolve(file);
                    }
                };
                img.onerror = function () {
                    URL.revokeObjectURL(objUrl);
                    resolve(file);
                };
                img.src = objUrl;
            });
        }

        // Gunakan capturing listener (true) agar berjalan SEBELUM inline onchange="previewFoto(this)"
        document.addEventListener('change', function (e) {
            const input = e.target;
            if (!input || input.tagName !== 'INPUT' || input.type !== 'file') return;
            if (input.dataset.uisCompressing === '1') return;

            // Bersihkan state error lama saat user memilih file baru
            input.classList.remove('is-invalid');
            if (input.parentElement) {
                input.parentElement.querySelectorAll('.invalid-feedback').forEach(function (el) {
                    el.classList.add('d-none');
                });
                const oldWarn = input.parentElement.querySelector('.uis-upload-warning');
                if (oldWarn) oldWarn.classList.add('d-none');
            }

            const files = input.files;
            if (!files || files.length === 0) return;

            const customMaxMb = parseFloat(input.getAttribute('data-max-mb') || '20');
            const maxMb = (!isNaN(customMaxMb) && customMaxMb > 0) ? customMaxMb : 20;
            const maxBytes = maxMb * 1024 * 1024;
            const acceptAttr = (input.getAttribute('accept') || '').toLowerCase();
            const expectsImageOnly = acceptAttr.includes('image') && !acceptAttr.includes('pdf') && !acceptAttr.includes('doc') && !acceptAttr.includes('xls');

            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const isImg = (file.type && file.type.startsWith('image/')) || /\.(jpe?g|png|webp|svg|gif)$/i.test(file.name);

                if (expectsImageOnly && !isImg) {
                    e.stopImmediatePropagation();
                    e.preventDefault();
                    input.value = '';
                    resetFilePreviews(input);
                    showUploadWarningPopup(
                        'Format File Tidak Sesuai Ketentuan!',
                        `File <strong>${file.name}</strong> bukan format gambar yang didukung.<br>Silakan unggah file gambar sesuai ketentuan (<strong>JPG, JPEG, PNG, atau WEBP</strong>).`,
                        `Peringatan: File "${file.name}" bukan format gambar yang didukung. Gunakan JPG, JPEG, PNG, atau WEBP.`,
                        input
                    );
                    return;
                }

                if (file.size > maxBytes) {
                    const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
                    e.stopImmediatePropagation();
                    e.preventDefault();
                    input.value = '';
                    resetFilePreviews(input);
                    showUploadWarningPopup(
                        'Ukuran File Melebihi Ketentuan!',
                        `File <strong>${file.name}</strong> berukuran <strong>${fileSizeMB} MB</strong>.<br>Batas maksimal ukuran file yang diperbolehkan adalah <strong>${maxMb} MB</strong>.`,
                        `Peringatan: File "${file.name}" berukuran ${fileSizeMB} MB. Maksimal ukuran file adalah ${maxMb} MB.`,
                        input
                    );
                    return;
                }
            }

            // Jika ada foto valid berukuran > 1.5 MB (misal foto kamera DSLR 4-19 MB), optimalkan otomatis agar upload ke server cepat & anti gagal
            const needsCompression = Array.from(files).some(function (f) {
                return f.size > 1.5 * 1024 * 1024 && (/\.(jpe?g|png|webp)$/i.test(f.name) || /^image\/(jpe?g|png|webp)$/i.test(f.type));
            });

            if (needsCompression && typeof DataTransfer !== 'undefined') {
                const form = input.closest('form');
                const submitBtn = form ? form.querySelector('button[type="submit"]') : null;
                const origBtnHtml = submitBtn ? submitBtn.innerHTML : '';
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memproses Foto...';
                }

                Promise.all(Array.from(files).map(compressLargeImageFile)).then(function (optimizedFiles) {
                    try {
                        const dt = new DataTransfer();
                        optimizedFiles.forEach(function (f) { dt.items.add(f); });
                        input.dataset.uisCompressing = '1';
                        input.files = dt.files;
                        delete input.dataset.uisCompressing;
                    } catch (err) {}
                }).finally(function () {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = origBtnHtml;
                    }
                });
            }
        }, true);

        @if((isset($errors) && $errors->any()) || session('upload_warning'))
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Swal !== 'undefined') {
                const errList = @json(isset($errors) ? $errors->all() : []);
                const warnSingle = @json(session('upload_warning'));
                const messages = errList.length > 0 ? errList : (warnSingle ? [warnSingle] : []);
                if (messages.length > 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan Validasi / Upload',
                        html: '<div class="text-start small"><ul class="mb-0 ps-3">' + messages.map(function (m) { return '<li class="mb-1">' + m + '</li>'; }).join('') + '</ul></div>',
                        confirmButtonText: 'Perbaiki',
                        confirmButtonColor: '#000000',
                        customClass: {
                            popup: 'rounded-4 shadow-lg border-0',
                            confirmButton: 'px-4 py-2 rounded-3 fw-semibold'
                        }
                    });
                }
            }
        });
        @endif
    </script>

    @stack('scripts')

</body>

</html>
