@extends('layouts.app')

@section('content')

<div class="untree_co-hero inner-page overlay" style="background-image: url('{{ asset('asset/images/bg sek 1.jpg') }}');">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <h1 class="mb-4 heading text-white" data-aos="fade-up" data-aos-delay="100">Sarana & Prasarana</h1>
                        <p class="text-white" data-aos="fade-up" data-aos-delay="200">Fasilitas lengkap dan modern untuk mendukung pembelajaran berkualitas</p>

                        <!-- Breadcrumb Navigation -->
                        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Beranda</a></li>
                                <li class="breadcrumb-item"><a href="#" class="text-white">Tentang</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Sarana & Prasarana</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section">
    <div class="container">
        <!-- Introduction -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center" data-aos="fade-up" data-aos-delay="0">
                <h2 class="line-bottom text-center mb-4">Fasilitas Modern SMP Negeri 5 Pagentan</h2>
                <p class="lead">Kami berkomitmen menyediakan sarana dan prasarana yang lengkap dan berkualitas untuk menciptakan lingkungan belajar yang optimal bagi siswa.</p>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row mb-5" data-aos="fade-up" data-aos-delay="100">
            <div class="col-lg-12">
                <div class="stats-container">
                    <div class="row text-center">
                        <div class="col-md-3 mb-4">
                            <div class="stat-item p-4 bg-light rounded shadow-sm">
                                <div class="stat-number display-4 font-weight-bold" data-number="24">0</div>
                                <div class="stat-label h5 mt-2">Ruang Kelas</div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="stat-item p-4 bg-light rounded shadow-sm">
                                <div class="stat-number display-4 font-weight-bold" data-number="3">0</div>
                                <div class="stat-label h5 mt-2">Laboratorium</div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="stat-item p-4 bg-light rounded shadow-sm">
                                <div class="stat-number display-4 font-weight-bold" data-number="5000">0</div>
                                <div class="stat-label h5 mt-2">Koleksi Buku</div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="stat-item p-4 bg-light rounded shadow-sm">
                                <div class="stat-number display-4 font-weight-bold" data-number="40">0</div>
                                <div class="stat-label h5 mt-2">Unit Komputer</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Facilities Features -->
        <div class="row mb-5" data-aos="fade-up" data-aos-delay="200">
            <div class="col-md-4 mb-4">
                <div class="feature p-4 text-center border rounded shadow-sm hover-shadow">
                    <span class="uil uil-volleyball display-4 text-primary mb-3"></span>
                    <h4>Lapangan Voli</h4>
                    <p>Lapangan voli dengan net berkualitas dan area yang memadai.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature p-4 text-center border rounded shadow-sm hover-shadow">
                    <span class="uil uil-football display-4 text-primary mb-3"></span>
                    <h4>Lapangan Sepak Bola</h4>
                    <p>Lapangan sepak bola berumput dengan ukuran standar.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature p-4 text-center border rounded shadow-sm hover-shadow">
                    <span class="uil uil-dumbbell display-4 text-primary mb-3"></span>
                    <h4>Fasilitas Gym</h4>
                    <p>Area fitness dengan peralatan olahraga yang lengkap dan aman.</p>
                </div>
            </div>
        </div>

        <!-- Supporting Facilities -->
        <div class="row mb-5" data-aos="fade-up" data-aos-delay="300">
            <div class="col-lg-12">
                <h3 class="mb-4">Fasilitas Pendukung</h3>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="feature p-4 text-center border rounded shadow-sm hover-shadow">
                            <span class="uil uil-book display-4 text-primary mb-3"></span>
                            <h4>Perpustakaan</h4>
                            <p>Perpustakaan dengan koleksi lebih dari 5000 buku dan area baca yang nyaman.</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="feature p-4 text-center border rounded shadow-sm hover-shadow">
                            <span class="uil uil-medkit display-4 text-primary mb-3"></span>
                            <h4>UKS</h4>
                            <p>Unit Kesehatan Sekolah dengan tenaga medis dan peralatan P3K lengkap.</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="feature p-4 text-center border rounded shadow-sm hover-shadow">
                            <span class="uil uil-restaurant display-4 text-primary mb-3"></span>
                            <h4>Kantin</h4>
                            <p>Kantin sekolah yang bersih dengan makanan sehat dan bergizi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Technology Facilities -->
        <div class="row mb-5" data-aos="fade-up" data-aos-delay="400">
            <div class="col-lg-12">
                <h3 class="mb-4">Fasilitas Teknologi</h3>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="feature p-4 text-center border rounded shadow-sm hover-shadow">
                            <span class="uil uil-wifi display-4 text-primary mb-3"></span>
                            <h4>WiFi Area</h4>
                            <p>Jaringan WiFi high-speed yang mencakup seluruh area sekolah.</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="feature p-4 text-center border rounded shadow-sm hover-shadow">
                            <span class="uil uil-projector display-4 text-primary mb-3"></span>
                            <h4>Smart Classroom</h4>
                            <p>Kelas pintar dengan teknologi multimedia dan sistem pembelajaran digital.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Facilities Gallery -->
        <div class="row" data-aos="fade-up" data-aos-delay="500">
            <div class="col-lg-12">
                <h3 class="mb-4">Galeri Fasilitas</h3>
                <div class="row gallery-grid">
                    <div class="col-md-4 mb-4">
                        <a href="{{ asset('asset/images/img-school-1-min.jpg') }}" data-fancybox="gallery" class="gallery-item">
                            <img src="{{ asset('asset/images/img-school-1-min.jpg') }}" alt="Ruang Kelas" class="img-fluid rounded">
                        </a>
                    </div>
                    <div class="col-md-4 mb-4">
                        <a href="{{ asset('asset/images/img-school-2-min.jpg') }}" data-fancybox="gallery" class="gallery-item">
                            <img src="{{ asset('asset/images/img-school-2-min.jpg') }}" alt="Laboratorium" class="img-fluid rounded">
                        </a>
                    </div>
                    <div class="col-md-4 mb-4">
                        <a href="{{ asset('asset/images/img-school-3-min.jpg') }}" data-fancybox="gallery" class="gallery-item">
                            <img src="{{ asset('asset/images/img-school-3-min.jpg') }}" alt="Lapangan Olahraga" class="img-fluid rounded">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</style>
    <!-- Footer -->
    <div class="site-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="widget">
                        <h3>Tentang Kami<span class="text-primary">.</span> </h3>
                        <p>SMP Negeri 5 Pagentan adalah lembaga pendidikan yang berkomitmen untuk memberikan pendidikan berkualitas dan membentuk generasi unggul yang berkarakter.</p>
                    </div> <!-- /.widget -->
                    <div class="widget">
                        <h3>Sosial Media</h3>
                        <ul class="list-unstyled social">
                            <li><a href="#"><span class="icon-instagram"></span></a></li>
                            <li><a href="#"><span class="icon-facebook"></span></a></li>
                            <li><a href="#"><span class="icon-youtube"></span></a></li>
                            <li><a href="#"><span class="icon-twitter"></span></a></li>
                        </ul>
                    </div> <!-- /.widget -->
                </div> <!-- /.col-lg-4 -->

                <div class="col-lg-4">
                    <div class="widget">
                        <h3>Informasi</h3>
                        <ul class="list-unstyled links">
                            <li><a href="{{ url('/pengumuman') }}">Pengumuman Terbaru</a></li>
                            <li><a href="{{ url('/ppdb') }}">Penerimaan Peserta Didik Baru</a></li>
                            <li><a href="{{ url('/kegiatan') }}">Kegiatan Sekolah</a></li>
                            <li><a href="{{ url('/galeri') }}">Galeri Foto</a></li>
                            <li><a href="{{ url('/guru-staf') }}">Guru & Staf</a></li>
                        </ul>
                    </div> <!-- /.widget -->
                </div> <!-- /.col-lg-4 -->

                <div class="col-lg-4">
                    <div class="widget">
                        <h3>Kontak & Lokasi</h3>
                        <address>
                            <i class="uil uil-map-marker"></i>
                            Jl. Raya Pagentan No. 123, Pagentan, Banjarnegara<br>
                            Jawa Tengah, Indonesia 53462
                        </address>
                        <ul class="list-unstyled links mb-3">
                            <li><a href="tel:+628123456789"><i class="uil uil-phone"></i> +62 812-3456-7890</a></li>
                            <li><a href="tel:+628987654321"><i class="uil uil-phone"></i> +62 898-7654-3210</a></li>
                            <li><a href="mailto:info@smpn5pagentan.sch.id"><i class="uil uil-envelope"></i> info@smpn5pagentan.sch.id</a></li>
                            <li><a href="mailto:admin@smpn5pagentan.sch.id"><i class="uil uil-envelope"></i> admin@smpn5pagentan.sch.id</a></li>
                        </ul>

                        <div class="map-container mt-3">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.758156684742!2d109.691722175725!3d-7.275258392730202!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMTYnMzEuMCJTIDEwOcKwNDEnMzQuMyJF!5e0!3m2!1sen!2sid!4v1621234567890!5m2!1sen!2sid"
                                width="100%"
                                height="150"
                                style="border:0; border-radius: 8px;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div> <!-- /.widget -->
                </div> <!-- /.col-lg-4 -->
            </div> <!-- /.row -->
            <div class="row mt-5">
                <div class="col-12 text-center">
                    <p>Copyright ©<script>document.write(new Date().getFullYear());</script>. All Rights Reserved. — Designed with love by <a href="https://untree.co">Untree.co</a>  Distributed By <a href="https://themewagon.com">ThemeWagon</a> <!-- License information: https://untree.co/license/ -->
                    </p></div>
            </div>
        </div> <!-- /.container -->
    </div> <!-- /.site-footer -->

    <style>
    /* Footer Styling */
    .site-footer {
        padding: 30px 0 20px;
    }

    .site-footer .widget {
        margin-bottom: 20px;
    }

    .site-footer .widget h3 {
        font-size: 16px;
        color: #ffffff;
        margin-bottom: 15px;
        font-weight: 600;
    }

    .site-footer address {
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.4;
        margin-bottom: 0.8rem;
        font-size: 12px;
    }

    .site-footer address i {
        color: #00aeff;
        margin-right: 0.4rem;
    }

    .site-footer .links li {
        margin-bottom: 0.4rem;
    }

    .site-footer .links a {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: color 0.3s ease;
        font-size: 12px;
    }

    .site-footer .links a:hover {
        color: #ffffff;
    }

    .site-footer .links a i {
        color: #00aeff;
        margin-right: 0.4rem;
        width: 14px;
    }

    /* Map Container Styling */
    .map-container {
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 1px 8px rgba(0,0,0,0.1);
    }

    /* Social Media Icons */
    .site-footer .social {
        margin-top: 15px;
    }

    .site-footer .social li {
        display: inline-block;
        margin-right: 0.4rem;
    }

    .site-footer .social a {
        display: inline-block;
        width: 28px;
        height: 28px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        text-align: center;
        line-height: 28px;
        color: #ffffff;
        transition: all 0.3s ease;
    }

    .site-footer .social a:hover {
        background: #00aeff;
        transform: translateY(-1px);
    }

    /* Copyright */
    .site-footer .copyright {
        color: rgba(255, 255, 255, 0.6);
        font-size: 11px;
        margin-top: 15px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .site-footer {
            padding: 25px 0 15px;
        }

        .site-footer .col-lg-4 {
            margin-bottom: 2rem;
        }

        .map-container iframe {
            height: 120px;
        }

        .site-footer .widget h3 {
            font-size: 14px;
            margin-bottom: 12px;
        }

        .site-footer address,
        .site-footer .links a {
            font-size: 11px;
        }
    }

    @media (max-width: 576px) {
        .site-footer {
            padding: 20px 0 10px;
        }

        .map-container iframe {
            height: 100px;
        }

        .site-footer .social a {
            width: 24px;
            height: 24px;
            line-height: 24px;
        }
    }
    </style>
@endsection
