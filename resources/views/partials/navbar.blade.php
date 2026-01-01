<div class="site-mobile-menu">
    <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close">
            <span class="icofont-close js-menu-toggle"></span>
        </div>
    </div>
    <div class="site-mobile-menu-body"></div>
</div>

<nav class="site-nav mb-5">
    <div class="pb-2 top-bar mb-3">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-6 col-lg-9">
                    <a class="small mr-3" href="#"><span class="icon-question-circle-o mr-2"></span> Hubungi Kami</a>
                    <a class="small mr-3" href="#"><span class="icon-phone mr-2"></span> </a>
                    <a class="small mr-3" href="#"><span class="icon-envelope mr-2"></span> mitholibin@gmail.com</a>
                </div>
                <div class="col-6 col-lg-3 text-right">
                    <a class="small mr-3" href="{{ url('/login') }}">
                        <span class="icon-lock"></span>
                    </a>
                    <a class="small" href="{{ url('/register') }}">
                        <span class="icon-person"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="sticky-nav js-sticky-header">
        <style>
            /* Fix posisi sticky */
            #sticky-wrapper.is-sticky {
                position: absolute !important;
            }

            /* ============================================================
               FIX WARNA DROPDOWN SAAT SCROLL (STICKY)
               ============================================================ */
            
            /* 1. Target Text Dropdown: Paksa jadi HITAM/ABU GELAP 
               Selector ini menargetkan id #sticky-wrapper yang digenerate oleh JS */
            #sticky-wrapper.is-sticky .site-navigation .site-menu .has-children .dropdown > li > a {
                color: #333333 !important; 
                text-align: left;
            }

            /* 2. Target Hover Dropdown: Paksa jadi HIJAU & Background TERANG */
            #sticky-wrapper.is-sticky .site-navigation .site-menu .has-children .dropdown > li > a:hover {
                color: #1fc07a !important;
                background-color: #f8f9fa !important;
            }

            /* 3. Target Item Aktif Dropdown: Paksa Putih dengan Background Hijau */
            #sticky-wrapper.is-sticky .site-navigation .site-menu .has-children .dropdown > li.active > a {
                color: #ffffff !important;
                background-color: #1fc07a !important;
            }

            /* 4. Pastikan Menu UTAMA (Level Atas) Tetap PUTIH */
            #sticky-wrapper.is-sticky .site-navigation .site-menu > li > a {
                color: #ffffff !important;
            }
        </style>

        <div class="container position-relative">
            <div class="site-navigation text-center">
                <a class="logo menu-absolute m-0" href="{{ url('/') }}" style="left: -100px;">
                    <img src="{{ asset('asset/images/Logo 22.png') }}" alt="Logo SMP N 5 Pagentan" style="height: 50px; width: auto; margin-right: 10px; border-radius: 10px;">
                    Mi Raudlatut Tholibin 
                </a>

                <ul class="js-clone-nav d-none d-lg-inline-block site-menu" style="margin-left: 150px;">
                    <li class="{{ request()->is('/') ? 'active' : '' }}">
                        <a href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="has-children {{ request()->is('sejarah') || request()->is('visi-misi') || request()->is('struktur-organisasi') ? 'active' : '' }}">
                        <a href="#">Tentang</a>
                        <ul class="dropdown">
                            <li><a href="{{ url('/sejarah') }}">Sejarah</a></li>
                            <li><a href="{{ url('/visi-misi') }}">Visi & Misi</a></li>
                            <li><a href="{{ url('/struktur-organisasi') }}">Struktur Organisasi</a></li>
                        </ul>
                    </li>
                    <li class="has-children {{ request()->is('pengumuman') || request()->is('kalender-akademik') || request()->is('kegiatan') ? 'active' : '' }}">
                        <a href="#">Pengumuman</a>
                        <ul class="dropdown">
                            <li><a href="{{ url('/pengumuman') }}">Pengumuman</a></li>
                            <li><a href="{{ url('/kalender-akademik') }}">Kalender Akademik</a></li>
                            <li><a href="{{ url('/kegiatan') }}">Kegiatan</a></li>
                        </ul>
                    </li>
                    <li class="{{ request()->is('galeri') ? 'active' : '' }}">
                        <a href="{{ url('/galeri') }}">Galeri</a>
                    </li>
                    <li class="{{ request()->is('ppdb') ? 'active' : '' }}">
                        <a href="{{ url('/ppdb') }}">PPDB</a>
                    </li>
                    <li class="{{ request()->is('contact') ? 'active' : '' }}">
                        <a href="{{ url('/contact') }}">Contact</a>
                    </li>
                </ul>

                <a class="burger ml-auto float-right site-menu-toggle js-menu-toggle d-inline-block d-lg-none light" data-target="#main-navbar" data-toggle="collapse" href="#">
                    <span></span>
                </a>

            </div>
        </div>
    </div>
</nav>