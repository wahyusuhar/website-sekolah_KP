@extends('layouts.app')

@section('content')

<div class="untree_co-hero inner-page overlay" style="background-image: linear-gradient(rgba(16, 236, 90, 0.55), rgba(136, 162, 231, 0.55)), url('{{ asset('asset/images/bg sek 1.jpg') }}'); background-size: cover; background-position: center;">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <h1 class="mb-4 heading text-white" data-aos="fade-up" data-aos-delay="100">Visi & Misi</h1>
                        <p class="text-white" data-aos="fade-up" data-aos-delay="200">Turut Serta Membangun Manusia Yang memiliki Keseimbangan Fikir Dan Dzikir Yakni manusia Yang Memiliki Wawasan Intelektual Dan Berakhlakul Karimah</p>

                        <!-- Breadcrumb Navigation -->
                        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Beranda</a></li>
                                <li class="breadcrumb-item"><a href="#" class="text-white">Tentang</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Visi & Misi</li>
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
        <!-- Visi Section -->
        <div class="row justify-content-center mb-5">
            <div class="col-12" data-aos="fade-up" data-aos-delay="0">
                <h2 class="section-heading text-center">Visi Sekolah</h2>
                <div class="modern-card mx-auto" data-aos="zoom-in" data-aos-delay="100">
                    <div class="card-content text-center">
                        <p class="vision-text">
                            @if($visionMission && $visionMission->vision)
                                "{{ $visionMission->vision }}"
                            @else
                                "Membentuk generasi yang peduli, bertanggung jawab, dan berkontribusi positif bagi masyarakat dan bangsa"
                            @endif
                        </p>
                        <div class="card-decoration">
                            <span></span>
                            <span class="dot"></span>
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
        .section-heading {
            color: #0ea86f;
            font-size: 2.5rem;
            font-weight: 600;
            margin-bottom: 2rem;
            position: relative;
        }
        .section-heading::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #0ea86f, #00d4ff);
            border-radius: 2px;
        }
        .modern-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            max-width: 900px;
            margin: 2rem auto;
            position: relative;
            overflow: hidden;
            padding: 3rem 2rem;
        }
        .modern-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            height: 6px;
            background: linear-gradient(90deg, #0ea86f, #00d4ff);
        }
        .vision-text {
            color: #2c3e50;
            font-size: 1.5rem;
            line-height: 1.6;
            font-weight: 500;
            margin-bottom: 1.5rem;
        }
        .card-decoration {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 2rem;
        }
        .card-decoration span {
            display: block;
            height: 2px;
            width: 30px;
            background: linear-gradient(90deg, #0ea86f, #00d4ff);
        }
        .card-decoration .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #0ea86f;
        }
        @media (max-width: 768px) {
            .section-heading {
                font-size: 2rem;
            }
            .vision-text {
                font-size: 1.25rem;
            }
            .modern-card {
                margin: 1rem;
                padding: 2rem 1rem;
            }
        }
        </style>

        <!-- Misi Section -->
        <div class="row justify-content-center mb-5">
            <div class="col-12" data-aos="fade-up" data-aos-delay="200">
                <h2 class="section-heading text-center">Misi Sekolah</h2>
                <div class="modern-card" data-aos="zoom-in" data-aos-delay="100">
                    <div class="card-content">
                        @if($visionMission && $visionMission->mission)
                            @php
                                $missions = explode("\n", $visionMission->mission);
                                $missions = array_filter(array_map('trim', $missions));
                                $icons = ['uil-lightbulb', 'uil-graduation-cap', 'uil-users-alt', 'uil-chart-line', 'uil-book-open', 'uil-star'];
                            @endphp
                            <div class="mission-grid">
                                @foreach($missions as $index => $mission)
                                    <div class="mission-item" data-aos="fade-up" data-aos-delay="{{ 300 + ($index * 100) }}">
                                        <div class="mission-icon">
                                            <i class="uil {{ $icons[$index % count($icons)] }}"></i>
                                        </div>
                                        <div class="mission-content">
                                            <h4>{{ $index + 1 }}. {{ $mission }}</h4>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="mission-main-text text-center mb-4">
                                Mengembangkan Proses Penyelenggaraan Pendidikan Sesuai Standar Isi, Standar Proses dan Standar Ketenagaan
                            </p>
                            <div class="mission-grid">
                                <div class="mission-item" data-aos="fade-up" data-aos-delay="300">
                                    <div class="mission-icon">
                                        <i class="uil uil-lightbulb"></i>
                                    </div>
                                    <div class="mission-content">
                                        <h4>1. Pembelajaran Inovatif</h4>
                                        <p>Menyelenggarakan pembelajaran yang aktif, kreatif, efektif, dan menyenangkan dengan menggunakan metode pembelajaran modern dan teknologi informasi.</p>
                                    </div>
                                </div>

                                <div class="mission-item" data-aos="fade-up" data-aos-delay="400">
                                    <div class="mission-icon">
                                        <i class="uil uil-graduation-cap"></i>
                                    </div>
                                    <div class="mission-content">
                                        <h4>2. Pembinaan Karakter</h4>
                                        <p>Membina peserta didik agar memiliki akhlak mulia, disiplin tinggi, tanggung jawab, dan kepedulian sosial melalui program bimbingan dan konseling.</p>
                                    </div>
                                </div>

                                <div class="mission-item centered" data-aos="fade-up" data-aos-delay="500">
                                    <div class="mission-icon">
                                        <i class="uil uil-users-alt"></i>
                                    </div>
                                    <div class="mission-content">
                                        <h4>3. Pengembangan Profesionalisme Guru</h4>
                                        <p>Meningkatkan kompetensi dan profesionalisme tenaga pendidik melalui pelatihan berkala, workshop, dan pengembangan diri secara berkelanjutan.</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <style>
        .mission-main-text {
            color: #2c3e50;
            font-size: 1.25rem;
            line-height: 1.6;
            font-weight: 500;
            max-width: 800px;
            margin: 0 auto 2rem;
        }
        .mission-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            padding: 1rem;
        }
        .mission-item {
            display: flex;
            gap: 1.5rem;
            padding: 1.5rem;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        /* Center a single mission-item when needed (used for item 3 after removing the 4th column) */
        .mission-item.centered {
            justify-self: center; /* center within the grid cell */
            max-width: 520px;    /* limit width so centering is visible */
            margin: 0 auto;
        }
        .mission-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .mission-icon {
            flex-shrink: 0;
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0ea86f 0%, #00d4ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }
        .mission-content h4 {
            color: #2c3e50;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }
        .mission-content p {
            color: #6c757d;
            font-size: 0.95rem;
            line-height: 1.6;
            margin: 0;
        }
        @media (max-width: 768px) {
            .mission-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            .mission-item {
                padding: 1rem;
            }
            .mission-main-text {
                font-size: 1.1rem;
                padding: 0 1rem;
            }
        }
        </style>

        <!-- Tujuan Sekolah -->
        <div class="row justify-content-center mt-5">
            <div class="col-lg-10" data-aos="fade-up" data-aos-delay="900">
                <div class="tujuan-container">
                    <h2 class="line-bottom text-center mb-4">Tujuan Sekolah</h2>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="tujuan-item">
                                <div class="tujuan-icon">
                                    <i class="uil uil-check-circle"></i>
                                </div>
                                <div class="tujuan-content">
                                    <h5>Meningkatkan Prestasi Akademik</h5>
                                    <p>Mencapai target prestasi akademik yang tinggi dengan rata-rata nilai UN/US yang kompetitif di tingkat kabupaten.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="tujuan-item">
                                <div class="tujuan-icon">
                                    <i class="uil uil-check-circle"></i>
                                </div>
                                <div class="tujuan-content">
                                    <h5>Membentuk Karakter Unggul</h5>
                                    <p>Membentuk karakter siswa yang berakhlak mulia, disiplin, jujur, dan memiliki integritas tinggi.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="tujuan-item">
                                <div class="tujuan-icon">
                                    <i class="uil uil-check-circle"></i>
                                </div>
                                <div class="tujuan-content">
                                    <h5>Pengembangan Bakat</h5>
                                    <p>Mengembangkan bakat dan minat siswa melalui program ekstrakurikuler yang beragam dan berkualitas.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="tujuan-item">
                                <div class="tujuan-icon">
                                    <i class="uil uil-check-circle"></i>
                                </div>
                                <div class="tujuan-content">
                                    <h5>Kesiapan Global</h5>
                                    <p>Menyiapkan siswa untuk menghadapi tantangan global dengan kemampuan bahasa asing dan teknologi informasi.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="tujuan-item">
                                <div class="tujuan-icon">
                                    <i class="uil uil-check-circle"></i>
                                </div>
                                <div class="tujuan-content">
                                    <h5>Kerjasama Sosial</h5>
                                    <p>Menjalin kerjasama yang baik dengan orang tua, masyarakat, dan stakeholder lainnya untuk mendukung pendidikan.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="tujuan-item">
                                <div class="tujuan-icon">
                                    <i class="uil uil-check-circle"></i>
                                </div>
                                <div class="tujuan-content">
                                    <h5>Inovasi Berkelanjutan</h5>
                                    <p>Menerapkan inovasi dalam proses pembelajaran dan pengelolaan sekolah secara berkelanjutan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="row mt-5">
            <div class="col-lg-12 text-center">
                <div class="cta-box" data-aos="fade-up" data-aos-delay="1000">
                    <h3>Bergabunglah dengan Kami</h3>
                    <p>Jadilah bagian dari komunitas Mi Raudlatut Tholibin yang berkomitmen mencetak generasi unggul</p>
                    <div class="mt-3">
                        <a href="{{ url('/') }}" class="btn btn-primary me-2">
                            <i class="uil uil-home"></i> Kembali ke Beranda
                        </a>
                        <a href="{{ url('/ppdb') }}" class="btn btn-outline-primary">
                            <i class="uil uil-graduation-cap"></i> Daftar PPDB
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Visi Container */
.visi-container {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
}

.visi-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #007bff, #28a745, #ffc107, #17a2b8);
}

.visi-text {
    font-weight: 500;
    line-height: 1.6;
    position: relative;
    z-index: 2;
}

.visi-decoration {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.decoration-line {
    width: 30px;
    height: 2px;
    background: #007bff;
    border-radius: 1px;
}

.decoration-circle {
    width: 8px;
    height: 8px;
    background: #007bff;
    border-radius: 50%;
}

/* Misi Cards */
.misi-card {
    background: white;
    padding: 2rem 1.5rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    text-align: center;
    height: 100%;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    overflow: hidden;
}

.misi-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.misi-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #007bff, #28a745, #ffc107, #17a2b8);
}

.misi-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    color: white;
    font-size: 2rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.misi-card h4 {
    color: #2c3e50;
    margin-bottom: 1rem;
    font-weight: 600;
}

.misi-card p {
    color: #6c757d;
    margin-bottom: 1.5rem;
    line-height: 1.6;
}

.misi-number {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 30px;
    height: 30px;
    background: #007bff;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 0.9rem;
}

/* Tujuan Container */
.tujuan-container {
    background: white;
    padding: 3rem;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.tujuan-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 2rem;
    padding: 1rem;
    border-radius: 10px;
    transition: background-color 0.3s ease;
}

.tujuan-item:hover {
    background-color: #f8f9fa;
}

.tujuan-icon {
    color: #28a745;
    font-size: 1.5rem;
    margin-right: 1rem;
    margin-top: 0.2rem;
}

.tujuan-content h5 {
    color: #2c3e50;
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.tujuan-content p {
    color: #6c757d;
    margin: 0;
    line-height: 1.5;
}

/* CTA Box */
.cta-box {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 3rem;
    border-radius: 20px;
    color: white;
}

.cta-box h3 {
    margin-bottom: 1rem;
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

/* Responsive Design */
@media (max-width: 768px) {
    .visi-container {
        padding: 2rem 1rem;
    }

    .visi-text {
        font-size: 1.2rem;
    }

    .misi-card {
        padding: 1.5rem 1rem;
    }

    .misi-icon {
        width: 60px;
        height: 60px;
        font-size: 1.5rem;
    }

    .tujuan-container {
        padding: 2rem 1rem;
    }

    .tujuan-item {
        flex-direction: column;
        text-align: center;
    }

    .tujuan-icon {
        margin-right: 0;
        margin-bottom: 1rem;
    }

    .cta-box {
        padding: 2rem 1.5rem;
    }
}
</style>

<!-- Footer -->
<div class="site-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="widget">
                    <h3>Tentang Kami<span class="text-primary">.</span> </h3>
                    <p>Mi Raudlatut Tholibin adalah lembaga pendidikan yang berkomitmen untuk memberikan pendidikan berkualitas dan membentuk generasi unggul yang berkarakter.</p>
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
                        <li><a href="mailto:info@miraudlatuttholibin.sch.id"><i class="uil uil-envelope"></i> info@miraudlatuttholibin.sch.id</a></li>
                        <li><a href="mailto:admin@miraudlatuttholibin.sch.id"><i class="uil uil-envelope"></i> admin@miraudlatuttholibin.sch.id</a></li>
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
