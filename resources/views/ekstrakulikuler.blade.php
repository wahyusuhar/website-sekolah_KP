@extends('layouts.app')

@section('content')

<div class="untree_co-hero inner-page overlay" style="background-image: url('{{ asset('asset/images/bg sek 1.jpg') }}');">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <h1 class="mb-4 heading text-white" data-aos="fade-up" data-aos-delay="100">Ekstrakurikuler</h1>
                        <p class="text-white" data-aos="fade-up" data-aos-delay="200">Pengembangan bakat dan minat siswa melalui berbagai kegiatan ekstrakurikuler yang menarik dan bermanfaat</p>

                        <!-- Breadcrumb Navigation -->
                        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Beranda</a></li>
                                <li class="breadcrumb-item"><a href="#" class="text-white">Akademik</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Ekstrakurikuler</li>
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
                <h2 class="line-bottom mb-4">Kegiatan Ekstrakurikuler SMP Negeri 5 Pagentan</h2>
                <p class="lead">Kami menyediakan berbagai kegiatan ekstrakurikuler yang dirancang untuk mengembangkan potensi siswa secara holistik, baik dalam bidang akademik, seni, olahraga, maupun kepemimpinan.</p>
            </div>
        </div>

        <!-- Filter Categories -->
        <div class="row justify-content-center mb-5" data-aos="fade-up" data-aos-delay="100">
            <div class="col-lg-10">
                <div class="filter-buttons text-center">
                    <button class="btn btn-outline-primary filter-btn active" data-filter="all">Semua</button>
                    <button class="btn btn-outline-success filter-btn" data-filter="olahraga">Olahraga</button>
                    <button class="btn btn-outline-info filter-btn" data-filter="seni">Seni</button>
                    <button class="btn btn-outline-warning filter-btn" data-filter="kepemimpinan">Kepemimpinan</button>
                    <button class="btn btn-outline-danger filter-btn" data-filter="teknologi">Teknologi</button>
                </div>
            </div>
        </div>

        <!-- Ekstrakurikuler Cards -->
        <div class="row" id="ekstrakurikuler-container">
            <!-- Olahraga -->
            <div class="col-md-6 col-lg-4 mb-4 ekstrakurikuler-item olahraga" data-aos="fade-up" data-aos-delay="100">
                <div class="ekstrakurikuler-card">
                    <div class="card-image">
                        <img src="{{ asset('asset/images/img_1.jpg') }}" alt="Basketball" class="img-fluid">
                        <div class="card-overlay">
                            <div class="card-category">Olahraga</div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="uil uil-basketball"></i>
                        </div>
                        <h4>Basketball</h4>
                        <p>Pengembangan kemampuan bermain basket dengan teknik dasar hingga strategi permainan tim.</p>
                        <div class="card-details">
                            <span class="detail-item"><i class="uil uil-calendar-alt"></i> Senin & Rabu</span>
                            <span class="detail-item"><i class="uil uil-clock"></i> 15:00 - 17:00</span>
                            <span class="detail-item"><i class="uil uil-users-alt"></i> 20 Siswa</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4 ekstrakurikuler-item olahraga" data-aos="fade-up" data-aos-delay="200">
                <div class="ekstrakurikuler-card">
                    <div class="card-image">
                        <img src="{{ asset('asset/images/img_2.jpg') }}" alt="Futsal" class="img-fluid">
                        <div class="card-overlay">
                            <div class="card-category">Olahraga</div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="uil uil-football"></i>
                        </div>
                        <h4>Futsal</h4>
                        <p>Latihan futsal intensif dengan fokus pada teknik individu dan kerja sama tim.</p>
                        <div class="card-details">
                            <span class="detail-item"><i class="uil uil-calendar-alt"></i> Selasa & Kamis</span>
                            <span class="detail-item"><i class="uil uil-clock"></i> 15:30 - 17:30</span>
                            <span class="detail-item"><i class="uil uil-users-alt"></i> 18 Siswa</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4 ekstrakurikuler-item olahraga" data-aos="fade-up" data-aos-delay="300">
                <div class="ekstrakurikuler-card">
                    <div class="card-image">
                        <img src="{{ asset('asset/images/img_3.jpg') }}" alt="Voli" class="img-fluid">
                        <div class="card-overlay">
                            <div class="card-category">Olahraga</div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="uil uil-volleyball"></i>
                        </div>
                        <h4>Bola Voli</h4>
                        <p>Pelatihan voli komprehensif dari teknik dasar hingga taktik permainan.</p>
                        <div class="card-details">
                            <span class="detail-item"><i class="uil uil-calendar-alt"></i> Rabu & Jumat</span>
                            <span class="detail-item"><i class="uil uil-clock"></i> 14:00 - 16:00</span>
                            <span class="detail-item"><i class="uil uil-users-alt"></i> 16 Siswa</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seni -->
            <div class="col-md-6 col-lg-4 mb-4 ekstrakurikuler-item seni" data-aos="fade-up" data-aos-delay="100">
                <div class="ekstrakurikuler-card">
                    <div class="card-image">
                        <img src="{{ asset('asset/images/img_4.jpg') }}" alt="Paduan Suara" class="img-fluid">
                        <div class="card-overlay">
                            <div class="card-category">Seni</div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="uil uil-music"></i>
                        </div>
                        <h4>Paduan Suara</h4>
                        <p>Berkembangnya bakat menyanyi melalui latihan vokal dan harmonisasi suara.</p>
                        <div class="card-details">
                            <span class="detail-item"><i class="uil uil-calendar-alt"></i> Senin & Kamis</span>
                            <span class="detail-item"><i class="uil uil-clock"></i> 14:30 - 16:30</span>
                            <span class="detail-item"><i class="uil uil-users-alt"></i> 25 Siswa</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4 ekstrakurikuler-item seni" data-aos="fade-up" data-aos-delay="200">
                <div class="ekstrakurikuler-card">
                    <div class="card-image">
                        <img src="{{ asset('asset/images/img_5.jpg') }}" alt="Tari Tradisional" class="img-fluid">
                        <div class="card-overlay">
                            <div class="card-category">Seni</div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="uil uil-play"></i>
                        </div>
                        <h4>Tari Tradisional</h4>
                        <p>Melestarikan budaya melalui tarian tradisional Jawa dan daerah sekitar.</p>
                        <div class="card-details">
                            <span class="detail-item"><i class="uil uil-calendar-alt"></i> Selasa & Jumat</span>
                            <span class="detail-item"><i class="uil uil-clock"></i> 15:00 - 17:00</span>
                            <span class="detail-item"><i class="uil uil-users-alt"></i> 20 Siswa</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4 ekstrakurikuler-item seni" data-aos="fade-up" data-aos-delay="300">
                <div class="ekstrakurikuler-card">
                    <div class="card-image">
                        <img src="{{ asset('asset/images/img_6.jpg') }}" alt="Teater" class="img-fluid">
                        <div class="card-overlay">
                            <div class="card-category">Seni</div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="uil uil-drama"></i>
                        </div>
                        <h4>Teater</h4>
                        <p>Pengembangan kreativitas melalui seni peran dan drama panggung.</p>
                        <div class="card-details">
                            <span class="detail-item"><i class="uil uil-calendar-alt"></i> Rabu & Sabtu</span>
                            <span class="detail-item"><i class="uil uil-clock"></i> 14:00 - 16:00</span>
                            <span class="detail-item"><i class="uil uil-users-alt"></i> 15 Siswa</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kepemimpinan -->
            <div class="col-md-6 col-lg-4 mb-4 ekstrakurikuler-item kepemimpinan" data-aos="fade-up" data-aos-delay="100">
                <div class="ekstrakurikuler-card">
                    <div class="card-image">
                        <img src="{{ asset('asset/images/img_7.jpg') }}" alt="Pramuka" class="img-fluid">
                        <div class="card-overlay">
                            <div class="card-category">Kepemimpinan</div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="uil uil-star"></i>
                        </div>
                        <h4>Pramuka</h4>
                        <p>Pembentukan karakter dan kepemimpinan melalui kegiatan kepramukaan.</p>
                        <div class="card-details">
                            <span class="detail-item"><i class="uil uil-calendar-alt"></i> Setiap Sabtu</span>
                            <span class="detail-item"><i class="uil uil-clock"></i> 08:00 - 12:00</span>
                            <span class="detail-item"><i class="uil uil-users-alt"></i> 30 Siswa</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4 ekstrakurikuler-item kepemimpinan" data-aos="fade-up" data-aos-delay="200">
                <div class="ekstrakurikuler-card">
                    <div class="card-image">
                        <img src="{{ asset('asset/images/img_8.jpg') }}" alt="OSIS" class="img-fluid">
                        <div class="card-overlay">
                            <div class="card-category">Kepemimpinan</div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="uil uil-users-alt"></i>
                        </div>
                        <h4>OSIS</h4>
                        <p>Organisasi siswa intra sekolah untuk mengembangkan bakat kepemimpinan.</p>
                        <div class="card-details">
                            <span class="detail-item"><i class="uil uil-calendar-alt"></i> Setiap Jumat</span>
                            <span class="detail-item"><i class="uil uil-clock"></i> 15:30 - 17:00</span>
                            <span class="detail-item"><i class="uil uil-users-alt"></i> 25 Siswa</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Teknologi -->
            <div class="col-md-6 col-lg-4 mb-4 ekstrakurikuler-item teknologi" data-aos="fade-up" data-aos-delay="100">
                <div class="ekstrakurikuler-card">
                    <div class="card-image">
                        <img src="{{ asset('asset/images/img_9.jpg') }}" alt="Robotik" class="img-fluid">
                        <div class="card-overlay">
                            <div class="card-category">Teknologi</div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="uil uil-robot"></i>
                        </div>
                        <h4>Robotik</h4>
                        <p>Pengenalan teknologi robotik dan programming dasar untuk persiapan era digital.</p>
                        <div class="card-details">
                            <span class="detail-item"><i class="uil uil-calendar-alt"></i> Senin & Kamis</span>
                            <span class="detail-item"><i class="uil uil-clock"></i> 14:00 - 16:00</span>
                            <span class="detail-item"><i class="uil uil-users-alt"></i> 12 Siswa</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4 ekstrakurikuler-item teknologi" data-aos="fade-up" data-aos-delay="200">
                <div class="ekstrakurikuler-card">
                    <div class="card-image">
                        <img src="{{ asset('asset/images/img_10.jpg') }}" alt="Multimedia" class="img-fluid">
                        <div class="card-overlay">
                            <div class="card-category">Teknologi</div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="uil uil-camera"></i>
                        </div>
                        <h4>Multimedia</h4>
                        <p>Pelatihan desain grafis, fotografi, dan editing video untuk media digital.</p>
                        <div class="card-details">
                            <span class="detail-item"><i class="uil uil-calendar-alt"></i> Selasa & Jumat</span>
                            <span class="detail-item"><i class="uil uil-clock"></i> 14:30 - 16:30</span>
                            <span class="detail-item"><i class="uil uil-users-alt"></i> 15 Siswa</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Benefits Section -->
        <div class="row mt-5" data-aos="fade-up" data-aos-delay="400">
            <div class="col-lg-12">
                <h2 class="line-bottom text-center mb-5">Manfaat Mengikuti Ekstrakurikuler</h2>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="benefit-card text-center">
                            <div class="benefit-icon">
                                <i class="uil uil-brain"></i>
                            </div>
                            <h4>Pengembangan Karakter</h4>
                            <p>Membentuk karakter yang kuat, disiplin, dan bertanggung jawab melalui kegiatan terstruktur.</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="benefit-card text-center">
                            <div class="benefit-icon">
                                <i class="uil uil-users-alt"></i>
                            </div>
                            <h4>Kemampuan Sosial</h4>
                            <p>Meningkatkan kemampuan berkomunikasi dan bekerja sama dalam tim.</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="benefit-card text-center">
                            <div class="benefit-icon">
                                <i class="uil uil-trophy"></i>
                            </div>
                            <h4>Prestasi & Kompetisi</h4>
                            <p>Persiapan untuk mengikuti kompetisi tingkat regional dan nasional.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="row mt-5">
            <div class="col-lg-12 text-center">
                <div class="cta-box" data-aos="fade-up">
                    <h3>Siap Mengembangkan Potensi Anda?</h3>
                    <p>Daftarkan diri Anda untuk mengikuti kegiatan ekstrakurikuler yang diminati</p>
                    <div class="mt-3">
                        <a href="{{ url('/') }}" class="btn btn-primary me-2">
                            <i class="uil uil-home"></i> Kembali ke Beranda
                        </a>
                        <a href="{{ url('/ppdb') }}" class="btn btn-outline-primary">
                            <i class="uil uil-graduation-cap"></i> Daftar Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Filter Buttons */
.filter-buttons .btn {
    margin: 0.25rem;
    border-radius: 25px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.filter-buttons .btn.active {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    border-color: #007bff;
    color: white;
}

/* Ekstrakurikuler Card */
.ekstrakurikuler-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%;
}

.ekstrakurikuler-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.card-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.ekstrakurikuler-card:hover .card-image img {
    transform: scale(1.05);
}

.card-overlay {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(0,123,255,0.9);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.card-content {
    padding: 1.5rem;
}

.card-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    margin: 0 auto 1rem;
}

.card-content h4 {
    color: #2c3e50;
    margin-bottom: 0.75rem;
    font-weight: 600;
    text-align: center;
}

.card-content p {
    color: #6c757d;
    text-align: center;
    margin-bottom: 1rem;
    line-height: 1.5;
}

.card-details {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.detail-item {
    display: flex;
    align-items: center;
    font-size: 0.85rem;
    color: #495057;
    background: #f8f9fa;
    padding: 0.25rem 0.5rem;
    border-radius: 10px;
}

.detail-item i {
    margin-right: 0.5rem;
    color: #007bff;
    width: 16px;
}

/* Benefit Cards */
.benefit-card {
    background: white;
    padding: 2rem 1.5rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.benefit-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.benefit-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
    margin: 0 auto 1rem;
}

.benefit-card h4 {
    color: #2c3e50;
    margin-bottom: 1rem;
    font-weight: 600;
}

.benefit-card p {
    color: #6c757d;
    line-height: 1.6;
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

/* Filter Animation */
.ekstrakurikuler-item {
    transition: all 0.3s ease;
}

.ekstrakurikuler-item.hide {
    opacity: 0;
    transform: scale(0.8);
    pointer-events: none;
}

/* Responsive Design */
@media (max-width: 768px) {
    .filter-buttons .btn {
        display: block;
        width: 100%;
        margin: 0.25rem 0;
    }

    .card-image {
        height: 150px;
    }

    .card-content {
        padding: 1rem;
    }

    .benefit-card {
        padding: 1.5rem 1rem;
    }

    .cta-box {
        padding: 2rem 1.5rem;
    }

    .cta-box .btn {
        margin-bottom: 0.5rem;
        display: block;
        width: 100%;
    }

    .cta-box .btn + .btn {
        margin-left: 0;
    }
}

@media (max-width: 576px) {
    .card-overlay {
        font-size: 0.7rem;
        padding: 0.2rem 0.5rem;
    }

    .detail-item {
        font-size: 0.8rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const ekstrakurikulerItems = document.querySelectorAll('.ekstrakurikuler-item');

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');

            const filterValue = this.getAttribute('data-filter');

            ekstrakurikulerItems.forEach(item => {
                if (filterValue === 'all' || item.classList.contains(filterValue)) {
                    item.classList.remove('hide');
                    item.style.display = 'block';
                } else {
                    item.classList.add('hide');
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endsection
