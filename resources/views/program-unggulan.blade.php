@extends('layouts.app')

@section('content')

<div class="untree_co-hero inner-page overlay" style="background-image: url('{{ asset('asset/images/bg sek 1.jpg') }}');">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <h1 class="mb-4 heading text-white" data-aos="fade-up" data-aos-delay="100">Program Unggulan</h1>
                        <p class="text-white" data-aos="fade-up" data-aos-delay="200">Program-program unggulan yang menjadi keunggulan SMP Negeri 5 Pagentan</p>

                        <!-- Breadcrumb Navigation -->
                        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Beranda</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Program Unggulan</li>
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
        <!-- Program Unggulan Cards -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center" data-aos="fade-up" data-aos-delay="0">
                <h2 class="line-bottom mb-4">Program Unggulan SMP Negeri 5 Pagentan</h2>
                <p>Berbagai program unggulan yang kami tawarkan untuk mendukung pengembangan potensi siswa secara holistik</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="program-card">
                    <div class="program-icon">
                        <i class="uil uil-music"></i>
                    </div>
                    <h4>Music Class</h4>
                    <p>Program seni musik yang mengembangkan kreativitas dan bakat seni siswa melalui berbagai instrumen dan teknik vokal.</p>
                    <div class="program-details">
                        <span class="badge bg-primary">Ekstrakurikuler</span>
                        <span class="badge bg-success">Gratis</span>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="program-card">
                    <div class="program-icon">
                        <i class="uil uil-calculator-alt"></i>
                    </div>
                    <h4>Math Class</h4>
                    <p>Program matematika intensif dengan metode pembelajaran inovatif dan penggunaan teknologi untuk meningkatkan kemampuan logika.</p>
                    <div class="program-details">
                        <span class="badge bg-warning">Intensif</span>
                        <span class="badge bg-info">Berbayar</span>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="program-card">
                    <div class="program-icon">
                        <i class="uil uil-book-open"></i>
                    </div>
                    <h4>English Class</h4>
                    <p>Program bahasa Inggris dengan native speaker dan metode komunikatif untuk mengembangkan kemampuan berbahasa global.</p>
                    <div class="program-details">
                        <span class="badge bg-success">Gratis</span>
                        <span class="badge bg-primary">Intensif</span>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="program-card">
                    <div class="program-icon">
                        <i class="uil uil-book-alt"></i>
                    </div>
                    <h4>Reading for Kids</h4>
                    <p>Program membaca intensif dengan perpustakaan digital dan buku-buku berkualitas untuk menumbuhkan budaya literasi.</p>
                    <div class="program-details">
                        <span class="badge bg-info">Berbayar</span>
                        <span class="badge bg-warning">Ekstrakurikuler</span>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="program-card">
                    <div class="program-icon">
                        <i class="uil uil-history"></i>
                    </div>
                    <h4>History Class</h4>
                    <p>Program sejarah interaktif dengan kunjungan ke situs bersejarah dan metode pembelajaran berbasis proyek.</p>
                    <div class="program-details">
                        <span class="badge bg-primary">Ekstrakurikuler</span>
                        <span class="badge bg-success">Gratis</span>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="program-card">
                    <div class="program-icon">
                        <i class="uil uil-headphones"></i>
                    </div>
                    <h4>Digital Literacy</h4>
                    <p>Program literasi digital yang meliputi coding, desain grafis, dan penggunaan teknologi informasi untuk persiapan era digital.</p>
                    <div class="program-details">
                        <span class="badge bg-warning">Intensif</span>
                        <span class="badge bg-info">Berbayar</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Program Details Section -->
        <div class="row mt-5">
            <div class="col-lg-12">
                <h2 class="line-bottom text-center mb-5" data-aos="fade-up">Detail Program Unggulan</h2>

                <div class="accordion" id="programAccordion">
                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="100">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                <i class="uil uil-music me-2"></i> Music Class - Program Seni Musik
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#programAccordion">
                            <div class="accordion-body">
                                <p>Program Music Class dirancang untuk mengembangkan bakat seni musik siswa dengan kurikulum yang komprehensif:</p>
                                <ul>
                                    <li>Pelatihan instrumen musik (piano, gitar, drum)</li>
                                    <li>Teknik vokal dan paduan suara</li>
                                    <li>Teori musik dan komposisi</li>
                                    <li>Konser tahunan dan pertunjukan seni</li>
                                </ul>
                                <p><strong>Jadwal:</strong> Setiap hari Selasa dan Kamis, 14:00 - 16:00 WIB</p>
                                <p><strong>Pembimbing:</strong> Guru Musik Bersertifikat</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="200">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                <i class="uil uil-calculator-alt me-2"></i> Math Class - Program Matematika Intensif
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#programAccordion">
                            <div class="accordion-body">
                                <p>Program Math Class menggunakan pendekatan inovatif untuk meningkatkan kemampuan matematika siswa:</p>
                                <ul>
                                    <li>Pembelajaran berbasis proyek</li>
                                    <li>Penggunaan software matematika</li>
                                    <li>Kompetisi matematika tingkat regional</li>
                                    <li>Persiapan Olimpiade Matematika</li>
                                </ul>
                                <p><strong>Jadwal:</strong> Setiap hari Senin dan Rabu, 13:00 - 15:00 WIB</p>
                                <p><strong>Pembimbing:</strong> Guru Matematika Berpengalaman</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="300">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                <i class="uil uil-book-open me-2"></i> English Class - Program Bahasa Inggris
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#programAccordion">
                            <div class="accordion-body">
                                <p>Program English Class dengan metode komunikatif dan native speaker:</p>
                                <ul>
                                    <li>Conversation practice dengan native speaker</li>
                                    <li>Grammar dan vocabulary building</li>
                                    <li>English debate club</li>
                                    <li>Persiapan TOEFL/IELTS untuk siswa tingkat atas</li>
                                </ul>
                                <p><strong>Jadwal:</strong> Setiap hari Selasa dan Jumat, 13:00 - 15:00 WIB</p>
                                <p><strong>Pembimbing:</strong> Native Speaker + Guru Bahasa Inggris</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="row mt-5">
            <div class="col-lg-12 text-center">
                <div class="cta-box" data-aos="fade-up">
                    <h3>Siap Bergabung dengan Program Unggulan Kami?</h3>
                    <p>Daftarkan diri Anda sekarang dan jadilah bagian dari generasi unggul SMP Negeri 5 Pagentan</p>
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
/* Program Card Styles */
.program-card {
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

.program-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.program-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #007bff, #28a745, #ffc107, #17a2b8);
}

.program-icon {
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

.program-card h4 {
    color: #2c3e50;
    margin-bottom: 1rem;
    font-weight: 600;
}

.program-card p {
    color: #6c757d;
    margin-bottom: 1.5rem;
    line-height: 1.6;
}

.program-details {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

/* Accordion Styles */
.accordion-item {
    border: none;
    border-radius: 10px;
    margin-bottom: 1rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    overflow: hidden;
}

.accordion-button {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: none;
    padding: 1.5rem;
    font-weight: 600;
    color: #495057;
    text-decoration: none;
    position: relative;
}

.accordion-button:not(.collapsed) {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    box-shadow: none;
}

.accordion-button:focus {
    box-shadow: none;
    border: none;
}

.accordion-body {
    padding: 1.5rem;
    background: white;
    border-top: 1px solid #dee2e6;
}

.accordion-body ul {
    padding-left: 1.5rem;
}

.accordion-body li {
    margin-bottom: 0.5rem;
    color: #6c757d;
}

.accordion-body strong {
    color: #495057;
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
    .program-card {
        padding: 1.5rem 1rem;
    }

    .program-icon {
        width: 60px;
        height: 60px;
        font-size: 1.5rem;
    }

    .accordion-button {
        padding: 1rem;
        font-size: 0.9rem;
    }

    .accordion-body {
        padding: 1rem;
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
