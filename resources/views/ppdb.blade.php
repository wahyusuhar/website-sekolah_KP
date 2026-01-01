@extends('layouts.app')

@section('content')

<div class="untree_co-hero inner-page overlay" style="background-image: url('{{ asset('asset/images/Home.jpeg') }}'); background-position: center 60%; background-size: cover; min-height: 320px;">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12 text-center">
                <h1 class="mb-4 heading text-white">Penerimaan Peserta Didik Baru (PPDB)</h1>
                <p class="text-white">Informasi pendaftaran, persyaratan, dan jadwal seleksi PPDB.</p>
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-8">
                <h2 class="line-bottom">Cara Pendaftaran</h2>
                <ol>
                    <li>Isi formulir pendaftaran secara online atau datang ke kantor sekolah.</li>
                    <li>Lengkapi fotokopi akta kelahiran, KTP orang tua, dan rapor terakhir.</li>
                    <li>Lakukan verifikasi berkas pada hari yang telah ditentukan.</li>
                </ol>

                <h3>Persyaratan</h3>
                <ul>
                    <li>Fotokopi akta kelahiran</li>
                    <li>Fotokopi Kartu Keluarga</li>
                    <li>Fotokopi rapor terakhir</li>
                    <li>Pasfoto 3x4 terbaru</li>
                </ul>

                <p>Untuk informasi lebih lanjut, hubungi kantor sekolah atau isi formulir kontak pada halaman Contact.</p>
            </div>
            <div class="col-lg-4">
                <div class="card p-3">
                    <h4>Jadwal Penting</h4>
                    <ul>
                        <li>Pendaftaran: 1 Juni - 30 Juni 2025</li>
                        <li>Verifikasi Berkas: 2 Juli 2025</li>
                        <li>Pengumuman Hasil: 10 Juli 2025</li>
                    </ul>
                    <a href="{{ url('/contact') }}" class="btn btn-primary mt-2">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
