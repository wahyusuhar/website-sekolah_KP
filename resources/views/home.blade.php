@extends('layouts.app')

@section('content')

{{-- navbar now included in layout --}}
<div class="untree_co-hero overlay" style="background-image: url('asset/images/home.jpeg');">
<div class="container">
<div class="row align-items-center justify-content-center">
<div class="col-12">
<div class="row justify-content-center">
<div class="col-lg-6 text-center">
<h1 class="mb-5 heading text-white" data-aos="fade-up" data-aos-delay="100">Selamat Datang Di Profil Mi Raudatutu Tholibin</h1>
<p class="mb-0" data-aos="fade-up" data-aos-delay="300"><a class="btn btn-secondary" href="{{ url('/sejarah') }}">Lihat Selengkapnya</a></p>
</div>
</div>
</div>
</div> <!-- /.row -->
</div> <!-- /.container -->
</div> <!-- /.untree_co-hero -->
<!-- Pengumuman block removed as requested -->
<style>
/* Styling for the headmaster welcome section */
.services-section .section-title h2{
    color: #1fc07a;
    font-size: 34px;
    font-weight: 600;
    margin-bottom: 18px;
}
.welcome-lead{
    font-size: 16px;
    line-height: 1.9;
    color: #333;
    text-align: justify;
    margin-bottom: 16px;
}
.welcome-signature{
    margin-top: 18px;
    font-style: normal;
    color: #555;
}
.img-wrap-2{ display:flex; align-items:flex-start; justify-content:center; }
.img-wrap-2 img{
    border-radius: 8px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    margin-top: 0; /* align with text */
    max-width: 100%;
    height: auto;
    object-fit: cover;
}
@media (max-width: 991px){
    .img-wrap-2 img{ margin-top: 0; }
}

/* Hero background: show image full (cover) and keep focal point centered */
.untree_co-hero{
    background-size: cover !important; /* fill area while preserving aspect */
    background-position: center 60% !important; /* shift focal point slightly down so subjects stay visible */
    background-repeat: no-repeat !important;
    min-height: 520px; /* taller for desktop to display subjects */
}
@media (max-width: 991px){
    /* on smaller screens keep focus a bit higher to avoid cutting headline */
    .untree_co-hero{ background-size: cover !important; min-height: 360px; background-position: center 40% !important; }
}
</style>

<div class="services-section">
<div class="container">
<div class="row justify-content-between align-items-center">
<div class="col-lg-6 mb-5 mb-lg-0">
    <div class="section-title mb-3" data-aos="fade-up" data-aos-delay="0">
        <h2 class="line-bottom mb-4">Sambutan Kepala Sekolah</h2>
    </div>
    <div data-aos="fade-up" data-aos-delay="100">
        <p class="welcome-lead">Assalamu'alaikum Warahmatullahi Wabarakatuh. Salam sejahtera untuk kita semua. Selamat datang di Mi Raudlatut Tholibin — sebuah lembaga pendidikan yang berkomitmen mencetak generasi berprestasi, berkarakter, dan berwawasan lingkungan. Kami bertekad memberikan pelayanan pendidikan terbaik melalui kurikulum yang relevan serta tenaga pendidik profesional.</p>

        <p class="welcome-lead">Sejak berdiri, sekolah terus berkembang dan berinovasi. Visi kami adalah <em>"Mewujudkan insan berprestasi, berkarakter, berbudaya, dan berwawasan lingkungan"</em>. Untuk mewujudkannya, kami fokus pada pembelajaran kreatif, penanaman nilai-nilai luhur, serta kerja sama erat dengan orang tua dan masyarakat.</p>

        <p class="welcome-signature"><strong>SOLIKUL HADI,S.PD</strong><br><small>Kepala Sekolah</small></p>
    </div>
    <ul class="ul-check list-unstyled mb-5 primary" data-aos="fade-up" data-aos-delay="200"></ul>
</div>
<div class="col-lg-5" data-aos="fade-up" data-aos-delay="0">
    <figure class="img-wrap-2">
        <img alt="Kepala Sekolah" class="img-fluid" src="{{ asset('asset/images/kepsek.png') }}"/>
        <div class="dotted"></div>
    </figure>
</div>
</div>
</div>
</div>
<div class="untree_co-section pt-0 bg-img overlay" style="background-image: url('asset/images/guru.jpeg');">
<div class="container">
<div class="row align-items-center justify-content-center text-center">
<div class="col-lg-7">
<h2 class="text-white mb-3" data-aos="fade-up" data-aos-delay="0">Pendidikan Untuk Pemimpin Masa Depan </h2>
<p class="text-white h5 mb-4" data-aos="fade-up" data-aos-delay="100">Mi Raudlatut Tholibin Pagentan berkomitmen untuk mencetak generasi berkarakter, berprestasi, dan berakhlak mulia.
Melalui semangat belajar yang tinggi dan lingkungan yang inspiratif, kami terus berinovasi dalam menciptakan pembelajaran yang menyenangkan dan bermakna bagi seluruh siswa.

“Membangun Masa Depan Cerah dengan Ilmu, Iman, dan Akhlak Mulia.”

Jelajahi website ini untuk mengenal lebih dekat profil sekolah, tenaga pendidik, kegiatan siswa, serta berbagai informasi terbaru seputar Mi Raudlatut Tholibin</p>
<p><a class="btn btn-secondary" data-aos="fade-up" data-aos-delay="200" href="#">Daftar Sekarang</a></p>
</div>
</div>
</div>
</div> <!-- /.untree_co-section -->
<div class="untree_co-section">
<div class="container">
<div class="row justify-content-between">
<div class="col-lg-5 mb-5">
<h2 class="line-bottom mb-4" data-aos="fade-up" data-aos-delay="0">Deskripsi Profile Sekolah</h2>
<p data-aos="fade-up" data-aos-delay="100">Jauh di balik bukit ilmu, di antara semangat dan harapan, berdirilah sebuah sekolah yang penuh makna.
Di tempat inilah, setiap langkah kecil menjadi awal dari mimpi besar — tempat para siswa belajar, tumbuh, dan berprestasi dengan bimbingan para guru terbaik.

Di sini kami belajar dengan semangat
Melangkah bersama dalam kebersamaan
Menggapai cita di samudra ilmu yang luas</p>
<ul class="list-unstyled ul-check mb-5 primary" data-aos="fade-up" data-aos-delay="200">
<li>Belajar</li>
<li>Bermain</li>
<!-- <li>mengukir sejarah</li> -->
</ul>
<div class="row count-numbers mb-5">
<div class="col-4 col-lg-4" data-aos="fade-up" data-aos-delay="0">
<span class="counter d-block"><span data-number="111">0</span><span></span></span>
<span class="caption-2">Jumlah Siswa</span>
</div>
<div class="col-4 col-lg-4" data-aos="fade-up" data-aos-delay="100">
<span class="counter d-block"><span data-number="8">0</span><span></span></span>
<span class="caption-2">Jumlah Guru</span>
</div>
<div class="col-4 col-lg-4" data-aos="fade-up" data-aos-delay="100">
<span class="counter d-block"><span data-number="5">0</span><span></span></span>
<span class="caption-2">Jumlah Penghargaan</span>
</div>
</div>
<p data-aos="fade-up" data-aos-delay="200">
<a class="btn btn-primary mr-1" href="{{ url('/contact') }}">Pendaftaran</a>
<a class="btn btn-outline-primary" href="#">Selengkapnya</a>
</p>
</div>
<div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
<div class="bg-1"></div>
<a class="video-wrap" data-fancybox="" href="https://vimeo.com/342333493">
<span class="play-wrap"><span class="icon-play"></span></span>
<img alt="Image" class="img-fluid rounded" src="{{ asset('asset/images/guru.jpeg') }}"/>
</a>
</div>
</div>
</div>
</div> <!-- /.untree_co-section -->
<div class="untree_co-section bg-light">
<div class="container">
<div class="row justify-content-center mb-5">
<div class="col-lg-7 text-center" data-aos="fade-up" data-aos-delay="0">
<h2 class="line-bottom text-center mb-4">Berita Terbaru</h2>
<p>Nun jauh di balik gunung kata, tersembunyi negeri sunyi tempat huruf-huruf lama berdiam, menunggu seseorang membacanya kembali.</p>
</div>
</div>
<div class="row align-items-stretch">
<div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
<div class="media-h d-flex h-100">
<figure>
<img alt="Image" src="{{ asset('asset/images/tugu.jpeg') }}"/>
</figure>
<div class="media-h-body">
<h2 class="mb-3"><a href="#">Pendidikan untuk Pemimpin Masa Depan</a></h2>
<div class="meta mb-2"><span class="icon-calendar mr-2"></span><span>22 Juni 2020</span> <span class="icon-person mr-2"></span>Admin</div>
<p>Mari bergabung bersama kami untuk membangun generasi pemimpin masa depan yang berakhlak mulia dan berprestasi.</p>
<p><a href="{{ url('/kegiatan') }}">Selengkapnya</a></p>
</div>
</div>
</div>
<div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
<div class="media-h d-flex h-100">
<figure>
<img alt="Image" src="{{ asset('asset/images/sekolah.jpeg') }}"/>
</figure>
<div class="media-h-body">
<h2 class="mb-3"><a href="#">segera daftarkan anak anda!!</a></h2>
<div class="meta mb-2"><span class="icon-calendar mr-2"></span><span>June 22, 2020</span> <span class="icon-person mr-2"></span>Admin</div>
<p>Informasi terbaru mengenai kegiatan dan prestasi sekolah.</p>
<p><a href="{{ url('/kegiatan') }}">Selengkapnya</a></p>
</div>
</div>
</div>
</div>
</div>
</div> <!-- /.untree_co-section -->
</div>
<div class="site-footer">-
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
    JL.PONPES NO.1, SIDORAHAYU, BUAY PEMACA, OKU SELATAN, SUMATRA SELATAN,<br>
    kode pos ; 32265
</address>
<ul class="list-unstyled links mb-3">
<li><a href="tel:+6285378204875"><i class="uil uil-phone"></i> +62 853-7820-4875</a></li>
<li><a href="tel:+6285378204875"><i class="uil uil-phone"></i> +62 853-7820-4875</a></li>
                <li><a href="mailto:mitholibin@gmail.com"><i class="uil uil-envelope"></i> mitholibin@gmail.com</a></li>
                <li><a href="mailto:mitholibin@gmail.com"><i class="uil uil-envelope"></i> mitholibin@gmail.com</a></li>
</ul>

<div class="map-container mt-3">
    <iframe
   <iframe src="https://maps.google.com/maps?q=Mi+Raudlatut+Tholibin+Sidorahayu+Buay+Pemaca+OKU+Selatan&t=&z=15&ie=UTF8&iwloc=&output=embed" width="100%" height="250" style="border:0; border-radius:8px;" allowfullscreen="" loading="lazy"></iframe>
</div>
</div> <!-- /.widget -->
</div> <!-- /.col-lg-4 -->
</div> <!-- /.row -->
<div class="row mt-5">
<div class="col-12 text-center">
<p>Hak Cipta ©<script>document.write(new Date().getFullYear());</script>. RAUDLATUT THOLIBIN | By <a href="#">Lutfi Hidayat</a> <!-- License information: https://untree.co/license/ -->
</p></div>
</div>
</div> <!-- /.container -->
</div> <!-- /.site-footer -->

<style>
/* Footer Styling */
.site-footer {
    padding: 50px 0 30px;
}

.site-footer .widget {
    margin-bottom: 30px;
}

.site-footer .widget h3 {
    font-size: 18px;
    color: #ffffff;
    margin-bottom: 20px;
    font-weight: 600;
}

.site-footer address {
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.6;
    margin-bottom: 1rem;
    font-size: 14px;
}

.site-footer address i {
    color: #00aeff;
    margin-right: 0.5rem;
}

.site-footer .links li {
    margin-bottom: 0.5rem;
}

.site-footer .links a {
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    transition: color 0.3s ease;
    font-size: 14px;
}

.site-footer .links a:hover {
    color: #ffffff;
}

.site-footer .links a i {
    color: #00aeff;
    margin-right: 0.5rem;
    width: 16px;
}

/* Map Container Styling */
.map-container {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

/* Social Media Icons */
.site-footer .social {
    margin-top: 20px;
}

.site-footer .social li {
    display: inline-block;
    margin-right: 0.5rem;
}

.site-footer .social a {
    display: inline-block;
    width: 36px;
    height: 36px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    text-align: center;
    line-height: 36px;
    color: #ffffff;
    transition: all 0.3s ease;
}

.site-footer .social a:hover {
    background: #00aeff;
    transform: translateY(-2px);
}

/* Copyright */
.site-footer .copyright {
    color: rgba(255, 255, 255, 0.6);
    font-size: 13px;
    margin-top: 20px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .site-footer {
        padding: 40px 0 20px;
    }

    .site-footer .col-lg-4 {
        margin-bottom: 2.5rem;
    }

    .map-container iframe {
        height: 150px;
    }

    .site-footer .widget h3 {
        font-size: 16px;
        margin-bottom: 15px;
    }

    .site-footer address,
    .site-footer .links a {
        font-size: 13px;
    }
}

@media (max-width: 576px) {
    .site-footer {
        padding: 30px 0 15px;
    }

    .map-container iframe {
        height: 120px;
    }

    .site-footer .social a {
        width: 32px;
        height: 32px;
        line-height: 32px;
    }
}
</style>

<div id="overlayer"></div>
<div class="loader">
<div class="spinner-border" role="status">
<span class="sr-only">Loading...</span>
</div>
</div>

@endsection
