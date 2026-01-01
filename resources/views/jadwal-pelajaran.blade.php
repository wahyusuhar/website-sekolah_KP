@extends('layouts.app')

@section('content')

<div class="untree_co-hero inner-page overlay" style="background-image: url('{{ asset('asset/images/bg sek 1.jpg') }}');">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <h1 class="mb-4 heading text-white" data-aos="fade-up" data-aos-delay="100">Jadwal Pelajaran</h1>
                        <p class="text-white" data-aos="fade-up" data-aos-delay="200">Jadwal pelajaran SMP Negeri 5 Pagentan yang terstruktur dan mudah diakses.</p>

                        <!-- Breadcrumb Navigation -->
                        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Beranda</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Jadwal Pelajaran</li>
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

        <div class="row mb-5">
            <div class="col-lg-12 text-center">
                <h2 class="line-bottom mb-4" data-aos="fade-up">Jadwal Pelajaran Mingguan</h2>
                <p data-aos="fade-up" data-aos-delay="100">Berikut adalah jadwal pelajaran untuk kelas VII sampai IX.</p>
            </div>
            <div class="col-lg-12" data-aos="fade-up" data-aos-delay="200">
                <table class="table table-bordered table-hover table-striped">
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
                            <td>Matematika (VII)</td>
                            <td>Bahasa Indonesia (VII)</td>
                            <td>IPA (VII)</td>
                            <td>Istirahat</td>
                            <td>Bahasa Inggris (VII)</td>
                        </tr>
                        <tr>
                            <td>Selasa</td>
                            <td>IPS (VIII)</td>
                            <td>Pendidikan Agama (VIII)</td>
                            <td>Seni Budaya (VIII)</td>
                            <td>Istirahat</td>
                            <td>Pendidikan Jasmani (VIII)</td>
                        </tr>
                        <tr>
                            <td>Rabu</td>
                            <td>Bahasa Indonesia (IX)</td>
                            <td>Matematika (IX)</td>
                            <td>IPA (IX)</td>
                            <td>Istirahat</td>
                            <td>Bahasa Inggris (IX)</td>
                        </tr>
                        <tr>
                            <td>Kamis</td>
                            <td>IPS (VII)</td>
                            <td>Pendidikan Agama (VII)</td>
                            <td>Seni Budaya (VII)</td>
                            <td>Istirahat</td>
                            <td>Pendidikan Jasmani (VII)</td>
                        </tr>
                        <tr>
                            <td>Jumat</td>
                            <td>Matematika (VIII)</td>
                            <td>Bahasa Indonesia (VIII)</td>
                            <td>IPA (VIII)</td>
                            <td>Istirahat</td>
                            <td>Bahasa Inggris (VIII)</td>
                        </tr>
                    </tbody>
                </table>
                <a href="{{ asset('asset/files/jadwal_pelajaran.xlsx') }}" class="btn btn-primary mt-3" download>Unduh Jadwal Pelajaran</a>
            </div>
        </div>

    </div>
</div>

@endsection
