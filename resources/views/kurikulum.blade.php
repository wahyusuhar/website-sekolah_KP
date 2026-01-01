@extends('layouts.app')

@section('content')

<div class="untree_co-hero inner-page overlay" style="background-image: url('{{ asset('asset/images/bg sek 1.jpg') }}');">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <h1 class="mb-4 heading text-white" data-aos="fade-up" data-aos-delay="100">Kurikulum</h1>
                        <p class="text-white" data-aos="fade-up" data-aos-delay="200">Informasi lengkap tentang kegiatan belajar mengajar di SMP Negeri 5 Pagentan</p>

                        <!-- Breadcrumb Navigation -->
                        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Beranda</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Kurikulum</li>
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

        <!-- Pengenalan Kurikulum -->
        <div class="row mb-5">
            <div class="col-lg-12 text-center">
                <h2 class="line-bottom mb-4" data-aos="fade-up">Pengenalan Kurikulum</h2>
                <p data-aos="fade-up" data-aos-delay="100">
                    Kurikulum SMP Negeri 5 Pagentan dirancang untuk memberikan pendidikan yang komprehensif dan berorientasi pada pengembangan karakter serta kompetensi akademik siswa.
                    Kurikulum ini mengacu pada standar nasional pendidikan dan disesuaikan dengan kebutuhan lokal serta perkembangan global.
                </p>
            </div>
        </div>

        <!-- Mata Pelajaran Kelas VII - IX -->
        <div class="row mb-5">
            <div class="col-lg-12 text-center">
                <h2 class="line-bottom mb-4" data-aos="fade-up">Mata Pelajaran Kelas VII - IX</h2>
            </div>
            <div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">
                <table class="table table-bordered table-striped">
                    <thead class="thead-primary">
                        <tr>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>VII</td>
                            <td>Matematika, Bahasa Indonesia, Bahasa Inggris, IPA, IPS, Pendidikan Agama, Seni Budaya, Pendidikan Jasmani</td>
                        </tr>
                        <tr>
                            <td>VIII</td>
                            <td>Matematika, Bahasa Indonesia, Bahasa Inggris, IPA, IPS, Pendidikan Agama, Seni Budaya, Pendidikan Jasmani</td>
                        </tr>
                        <tr>
                            <td>IX</td>
                            <td>Matematika, Bahasa Indonesia, Bahasa Inggris, IPA, IPS, Pendidikan Agama, Seni Budaya, Pendidikan Jasmani</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Jadwal Pelajaran -->
        <div class="row mb-5">
            <div class="col-lg-12 text-center">
                <h2 class="line-bottom mb-4" data-aos="fade-up">Jadwal Pelajaran</h2>
                <p data-aos="fade-up" data-aos-delay="100">Jadwal pelajaran dapat diunduh dalam format tabel untuk memudahkan orang tua dan siswa.</p>
                <a href="{{ asset('asset/files/jadwal_pelajaran.xlsx') }}" class="btn btn-primary" download>Unduh Jadwal Pelajaran</a>
            </div>
            <div class="col-lg-12" data-aos="fade-up" data-aos-delay="200">
                <table class="table table-bordered table-striped mt-3">
                    <thead class="thead-primary">
                        <tr>
                            <th>Hari</th>
                            <th>07:00 - 08:00</th>
                            <th>08:00 - 09:00</th>
                            <th>09:00 - 10:00</th>
                            <th>10:00 - 11:00</th>
                            <th>11:00 - 12:00</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Senin</td>
                            <td>Matematika</td>
                            <td>Bahasa Indonesia</td>
                            <td>IPA</td>
                            <td>Istirahat</td>
                            <td>Bahasa Inggris</td>
                        </tr>
                        <tr>
                            <td>Selasa</td>
                            <td>IPS</td>
                            <td>Pendidikan Agama</td>
                            <td>Seni Budaya</td>
                            <td>Istirahat</td>
                            <td>Pendidikan Jasmani</td>
                        </tr>
                        <tr>
                            <td>Rabu</td>
                            <td>Bahasa Indonesia</td>
                            <td>Matematika</td>
                            <td>IPA</td>
                            <td>Istirahat</td>
                            <td>Bahasa Inggris</td>
                        </tr>
                        <tr>
                            <td>Kamis</td>
                            <td>IPS</td>
                            <td>Pendidikan Agama</td>
                            <td>Seni Budaya</td>
                            <td>Istirahat</td>
                            <td>Pendidikan Jasmani</td>
                        </tr>
                        <tr>
                            <td>Jumat</td>
                            <td>Matematika</td>
                            <td>Bahasa Indonesia</td>
                            <td>IPA</td>
                            <td>Istirahat</td>
                            <td>Bahasa Inggris</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Penilaian dan Evaluasi -->
        <div class="row mb-5">
            <div class="col-lg-12 text-center">
                <h2 class="line-bottom mb-4" data-aos="fade-up">Penilaian dan Evaluasi</h2>
                <p data-aos="fade-up" data-aos-delay="100">
                    Sistem penilaian di SMP Negeri 5 Pagentan menggunakan kombinasi penilaian formatif dan sumatif untuk mengukur pencapaian kompetensi siswa.
                    Orang tua dapat mengakses laporan hasil belajar anak melalui portal sekolah yang aman dan terpercaya.
                </p>
                <div data-aos="fade-up" data-aos-delay="200" class="text-center mt-3">
                    <a href="{{ url('/laporan-hasil-belajar') }}" class="btn btn-primary">Akses Laporan Hasil Belajar</a>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
