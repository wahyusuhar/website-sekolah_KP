@extends('layouts.app')

@section('content')

<div class="untree_co-hero inner-page overlay" style="background-image: url('{{ asset('asset/images/gedung sekolah.jpeg') }}');">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <h1 class="mb-4 heading text-white" data-aos="fade-up" data-aos-delay="100">Sejarah Sekolah</h1>
                        <p class="text-white" data-aos="fade-up" data-aos-delay="200">Perjalanan panjang membangun pendidikan berkualitas untuk generasi bangsa</p>

                        <!-- Breadcrumb Navigation -->
                        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Beranda</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Sejarah</li>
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
        <!-- Bagian Gambar & Deskripsi -->
        <div class="row align-items-center mb-5">
            <div class="col-md-6 mb-4 mb-md-0" data-aos="fade-right">
                <img src="{{ asset('asset/images/GEDUNG3.jpeg') }}" alt="Foto Sekolah" class="img-fluid rounded shadow-lg">
                <div class="mt-3 text-center">
                    <small class="text-muted">Gedung Mi Raudlatut Tholibin tahun 2025</small>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-left">
                <h2 class="line-bottom mb-4">Awal Berdiri & Perkembangan</h2>
                <p class="text-secondary">
                    <strong>Mi Raudlatut Tholibin</strong> Mi Raudlatut Tholibin didirikan pada tahun 2008 dan telah mengalami perkembangan, yang ditandai dengan peningkatan status akreditasi dan pembaruan kurikulum.</p>
                <p class="text-secondary">
                    Awal berdiri<br>
                    Tahun pendirian: Sekolah ini resmi berdiri dan mulai beroperasi pada 3 Juli 2008.
                    Dasar hukum: Pendiriannya ditetapkan berdasarkan Surat Keputusan (SK) Pemerintah Daerah dengan nomor 421.2/287 TAHUN 2008.
                    Status awal: Sejak awal didirikan, sekolah ini berstatus negeri dan dikelola oleh Pemerintah Daerah Kabupaten Banjarnegara.
                </p>
                <p class="text-secondary">
                    Perkembangan<br>
                    Akreditasi: Sekolah ini berhasil meningkatkan status akreditasinya dan saat ini telah terakreditasi A, dengan masa berlaku hingga tahun 2026.
                    Kurikulum: Mi Raudlatut Tholibin telah mengadopsi Kurikulum Merdeka untuk menunjang proses pembelajaran.
                    Kepemimpinan: Perkembangan sekolah juga ditunjang oleh kepemimpinan kepala sekolah seperti Fajar Mujisantosa, serta dukungan dari berbagai pihak termasuk komite sekolah dan operator sekolah.
                    Fasilitas dan program: Situs web sekolah menunjukkan bahwa ada fokus pada pengembangan sarana dan prasarana, program kerja, serta berbagai kegiatan ekstrakurikuler.
                </p>
                    <div class="mt-4">
                    <a href="{{ url('/') }}" class="btn btn-beranda">
                        <i class="uil uil-home"></i> Kembali ke Beranda
                    </a>
                    <a href="{{ url('/visi-misi') }}" class="btn btn-outline-primary ms-2">
                        <i class="uil uil-eye"></i> Lihat Visi & Misi
                    </a>
                </div>
            </div>
        </div>

        <!-- Kartu Ringkasan Sejarah -->
        <div class="row mb-5" data-aos="fade-up">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="history-card p-4 rounded">
                            <h4 class="mb-2">Visi & Misi</h4>
                            <p class="mb-2">Ringkasan visi dan misi sekolah yang berfokus pada pembentukan karakter dan prestasi siswa.</p>
                            <a href="{{ url('/visi-misi') }}" class="btn btn-light btn-sm">Selengkapnya</a>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="history-card p-4 rounded">
                            <h4 class="mb-2">Perkembangan</h4>
                            <p class="mb-2">Sorotan perkembangan sekolah: akreditasi, fasilitas, dan pencapaian selama bertahun-tahun.</p>
                            <a href="#timeline" class="btn btn-light btn-sm">Lihat Linimasa</a>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="history-card p-4 rounded">
                            <h4 class="mb-2">Galeri</h4>
                            <p class="mb-2">Kumpulan foto dokumentasi kegiatan dan momen bersejarah sekolah.</p>
                            <a href="#" class="btn btn-light btn-sm">Buka Galeri</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timeline Modern -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10">
                <h2 class="line-bottom text-center mb-5" data-aos="fade-up">Linimasa Perkembangan</h2>

                <div class="timeline-modern">
                    <!-- Timeline Item 1 -->
                    <div class="timeline-item-modern" data-aos="fade-up">
                        <div class="timeline-date">1995</div>
                        <div class="timeline-content-modern">
                            <div class="timeline-icon">
                                <i class="uil uil-building"></i>
                            </div>
                            <h4>Pendirian Sekolah</h4>
                            <p>Resmi berdiri dengan 3 ruang kelas dan 50 siswa pertama</p>
                            <span class="timeline-dot"></span>
                        </div>
                    </div>

                    <!-- Timeline Item 2 -->
                    <div class="timeline-item-modern" data-aos="fade-up" data-aos-delay="100">
                        <div class="timeline-date">2005</div>
                        <div class="timeline-content-modern">
                            <div class="timeline-icon">
                                <i class="uil uil-expand-arrows"></i>
                            </div>
                            <h4>Ekspansi Fasilitas</h4>
                            <p>Penambahan laboratorium komputer dan perpustakaan modern</p>
                            <span class="timeline-dot"></span>
                        </div>
                    </div>

                    <!-- Timeline Item 3 -->
                    <div class="timeline-item-modern" data-aos="fade-up" data-aos-delay="200">
                        <div class="timeline-date">2015</div>
                        <div class="timeline-content-modern">
                            <div class="timeline-icon">
                                <i class="uil uil-trophy"></i>
                            </div>
                            <h4>Pencapaian Prestasi</h4>
                            <p>Meraih penghargaan Sekolah Berprestasi tingkat kabupaten</p>
                            <span class="timeline-dot"></span>
                        </div>
                    </div>

                    <!-- Timeline Item 4 -->
                    <div class="timeline-item-modern" data-aos="fade-up" data-aos-delay="300">
                        <div class="timeline-date">2023</div>
                        <div class="timeline-content-modern">
                            <div class="timeline-icon">
                                <i class="uil uil-laptop"></i>
                            </div>
                            <h4>Era Digital</h4>
                            <p>Peluncuran website resmi dan integrasi teknologi digital</p>
                            <span class="timeline-dot"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Prestasi -->
        <div class="row mb-5" data-aos="fade-up">
            <div class="col-lg-12 text-center">
                <h2 class="line-bottom mb-4">Prestasi & Pencapaian</h2>
            </div>
            <div class="col-md-3 text-center mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-box">
                    <h3 class="text-primary">1000+</h3>
                    <p>Lulusan Berprestasi</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-box">
                    <h3 class="text-success">50+</h3>
                    <p>Penghargaan Nasional</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-box">
                    <h3 class="text-warning">25+</h3>
                    <p>Tahun Pengalaman</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-4" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-box">
                    <h3 class="text-info">98%</h3>
                    <p>Tingkat Kelulusan</p>
                </div>
            </div>
        </div>

        <!-- Gallery Modern -->
        <div class="row mt-5">
            <div class="col-lg-12 text-center mb-4">
                <h2 class="line-bottom" data-aos="fade-up">Galeri Sejarah</h2>
                <p class="text-muted" data-aos="fade-up" data-aos-delay="100">Momen-momen bersejarah perjalanan sekolah</p>
            </div>
            <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="gallery-item">
                    <a href="{{ asset('asset/images/img-school-1-min.jpg') }}" data-fancybox="gallery">
                        <img src="{{ asset('asset/images/img-school-1-min.jpg') }}" alt="Gedung Sekolah" class="img-fluid rounded shadow">
                        <div class="gallery-overlay">
                            <i class="uil uil-search-plus"></i>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="gallery-item">
                    <a href="{{ asset('asset/images/img-school-2-min.jpg') }}" data-fancybox="gallery">
                        <img src="{{ asset('asset/images/img-school-2-min.jpg') }}" alt="Kegiatan Siswa" class="img-fluid rounded shadow">
                        <div class="gallery-overlay">
                            <i class="uil uil-search-plus"></i>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="300">
                <div class="gallery-item">
                    <a href="{{ asset('asset/images/img-school-3-min.jpg') }}" data-fancybox="gallery">
                        <img src="{{ asset('asset/images/img-school-3-min.jpg') }}" alt="Lapangan Sekolah" class="img-fluid rounded shadow">
                        <div class="gallery-overlay">
                            <i class="uil uil-search-plus"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
/* Modern Timeline Styles */
.timeline-modern {
    position: relative;
    padding: 2rem 0;
}

.timeline-modern::before {
    content: '';
    position: absolute;
    left: 50%;
    top: 0;
    bottom: 0;
    width: 2px;
    background: linear-gradient(180deg, #007bff, #6c757d);
    transform: translateX(-50%);
}

.timeline-item-modern {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 3rem;
    position: relative;
}

.timeline-date {
    width: 120px;
    text-align: center;
    font-weight: bold;
    font-size: 1.2rem;
    color: #007bff;
    background: white;
    padding: 0.5rem;
    border: 2px solid #007bff;
    border-radius: 25px;
    z-index: 2;
}

.timeline-content-modern {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(233, 242, 243, 0.1);
    margin: 0 2rem;
    position: relative;
    flex: 1;
    max-width: 400px;
}

.timeline-content-modern h4 {
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.timeline-content-modern p {
    color: #6c757d;
    margin-bottom: 0;
}

.timeline-icon {
    position: absolute;
    top: -20px;
    left: 50%;
    transform: translateX(-50%);
    background: #007bff;
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.timeline-dot {
    position: absolute;
    top: 50%;
    right: -15px;
    width: 12px;
    height: 12px;
    background: #0e1011ff;
    border-radius: 50%;
    transform: translateY(-50%);
}

/* Stat Box Styles */
.stat-box {
    padding: 2rem 1rem;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.stat-box:hover {
    transform: translateY(-5px);
}

.stat-box h3 {
    font-size: 2.5rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
}

/* Gallery Styles */
.gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
}

.gallery-item img {
    transition: transform 0.3s ease;
}

.gallery-item:hover img {
    transform: scale(1.05);
}

.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,123,255,0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.gallery-item:hover .gallery-overlay {
    opacity: 1;
}

.gallery-overlay i {
    color: white;
    font-size: 2rem;
}

/* Breadcrumb Styles */
.breadcrumb {
    background: transparent;
    padding: 0;
    margin-bottom: 0;
}

.breadcrumb-item a {
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb-item a:hover {
    color: white;
}

.breadcrumb-item.active {
    color: white;
}

.breadcrumb-item + .breadcrumb-item::before {
    color: rgba(255,255,255,0.6);
}

/* Custom Beranda button */
.btn-beranda {
    background: #fff !important;
    color: #1beb08ff !important; !important; /* hijau yang konsisten dengan tema */
}
.btn-beranda:hover {
    background: #1beb08ff !important;
    color: #fff !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .timeline-modern::before {
        left: 20px;
    }

    .timeline-item-modern {
        flex-direction: column;
        text-align: left;
        margin-left: 60px;
    }

    .timeline-date {
        margin-bottom: 1rem;
        align-self: flex-start;
    }

    .timeline-content-modern {
        margin: 0;
        text-align: left;
    }

    .timeline-icon {
        left: -50px;
        top: 50%;
        transform: translateY(-50%);
    }

    .timeline-dot {
        left: -25px;
        right: auto;
    }
}
</style>

<style>
/* History cards styling */
.history-card{
    background: linear-gradient(180deg,#1fc07a 0%,#0ea86f 100%);
    color: #fff;
    box-shadow: 0 8px 24px rgba(14,168,111,0.12);
}
.history-card h4{ color: #fff; font-weight:600; }
.history-card p{ color: rgba(255,255,255,0.95); }
.history-card .btn-light{ background: rgba(255,255,255,0.95); color: #0ea86f; }
.history-card .btn-light:hover{ background: #fff; color: #0b7a54; }

@media (max-width: 767px){
    .history-card{ text-align: center; }
}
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
                            JL.PONPES NO.1, SIDORAHAYU, BUAY PEMACA, OKU SELATAN, SUMATRA SELATAN,<br>
                            kode pos ; 32265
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
