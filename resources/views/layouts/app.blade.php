<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Raudlatut Tholibin</title>

    <link rel="icon" href="{{ asset('asset/images/Logo 22.png') }}" type="image/png">

    <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/jquery.fancybox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/fonts/flaticon/font/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/struktur.css') }}">

    <style>
        /* =========================================
           1. STYLE NAVBAR UTAMA (LEVEL ATAS)
           ========================================= */
        /* Warna teks menu utama (Home, Profil, Pengumuman, dll) - Wajib Putih */
        .site-nav .site-navigation .site-menu > li > a {
            color: #ffffff !important;
            transition: all 0.3s ease;
        }

        /* Saat menu utama di-hover atau aktif */
        .site-nav .site-navigation .site-menu > li:hover > a,
        .site-nav .site-navigation .site-menu > li.active > a {
            color: #ffffff !important;
            opacity: 0.9;
        }

        /* Pastikan sticky nav (saat scroll navbar jadi hijau) menu atas tetap putih */
        .sticky-wrapper.is-sticky .site-navbar .site-menu > li > a {
            color: #ffffff !important;
        }

        /* =========================================
           2. STYLE DROPDOWN (GLOBAL)
           ========================================= */
        
        /* Container Dropdown (Kotak Putih) */
        .site-nav .site-navigation .site-menu .has-children .dropdown {
            background: #ffffff !important;
            border-top: 3px solid #1fc07a !important; /* Aksen hijau di atas */
            border-radius: 0 0 5px 5px !important;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
            padding: 10px 0 !important;
            margin-top: 0 !important;
        }

        /* --- ITEM DROPDOWN (NORMAL STATE) --- */
        .site-nav .site-navigation .site-menu .has-children .dropdown > li > a,
        .site-nav .site-navigation .site-menu > li.has-children:hover .dropdown > li > a,
        .site-nav .site-navigation .site-menu > li.has-children.active .dropdown > li > a {
            color: #333333 !important; /* Paksa Hitam Abu-abu */
            font-weight: 500 !important;
            padding: 8px 20px !important;
            display: block !important;
            text-align: left !important;
            background: transparent !important;
        }

        /* --- ITEM DROPDOWN SAAT DI-HOVER --- */
        .site-nav .site-navigation .site-menu .has-children .dropdown > li > a:hover {
            background-color: #f8f9fa !important;
            color: #1fc07a !important; /* Text Hijau */
            padding-left: 25px !important;
        }

        /* --- ITEM DROPDOWN YANG SEDANG AKTIF --- */
        .site-nav .site-navigation .site-menu .has-children .dropdown > li.active > a {
            background-color: #1fc07a !important;
            color: #ffffff !important;
        }

        /* =========================================
           3. FIX KHUSUS SAAT SCROLL (STICKY NAVBAR)
           Ini adalah bagian penting yang memperbaiki bug
           teks putih saat navbar discroll.
           ========================================= */
        
        /* Paksa teks dropdown menjadi HITAM saat mode sticky (is-sticky) */
        .sticky-wrapper.is-sticky .site-navbar .site-menu .has-children .dropdown > li > a {
            color: #333333 !important; 
        }

        /* Hover effect saat mode sticky */
        .sticky-wrapper.is-sticky .site-navbar .site-menu .has-children .dropdown > li > a:hover {
            color: #1fc07a !important;
            background-color: #f8f9fa !important;
        }

        /* Active effect saat mode sticky */
        .sticky-wrapper.is-sticky .site-navbar .site-menu .has-children .dropdown > li.active > a {
            color: #ffffff !important;
            background-color: #1fc07a !important;
        }

    </style>
</head>
<body>

    @include('partials.navbar')

    @yield('content')

    <script src="{{ asset('asset/js/jquery-3.4.1.min.js') }}"></script>
    <script src="{{ asset('asset/js/popper.min.js') }}"></script>
    <script src="{{ asset('asset/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('asset/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('asset/js/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('asset/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('asset/js/jquery.fancybox.min.js') }}"></script>
    <script src="{{ asset('asset/js/jquery.sticky.js') }}"></script>
    <script src="{{ asset('asset/js/aos.js') }}"></script>
    <script src="{{ asset('asset/js/custom.js') }}"></script>
</body>
</html>