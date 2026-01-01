@extends('layouts.app')

@section('content')

<div class="untree_co-hero inner-page overlay" style="background-image: url('{{ asset('asset/images/guru.jpeg') }}'); background-position: center 60%; background-size: cover; min-height: 320px;">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12 text-center">
                <h1 class="mb-4 heading text-white">Contact</h1>
                <p class="text-white">Hubungi kami untuk informasi lebih lanjut.</p>
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <h3>Kontak & Lokasi</h3>
                <p><i class="uil uil-map-marker"></i> JL.PONPES NO.1, SIDORAHAYU, BUAY PEMACA, OKU SELATAN, SUMATRA SELATAN, kode pos ; 32265</p>
                <p><i class="uil uil-phone"></i> +62 812-3456-7890</p>
                <p><i class="uil uil-envelope"></i> mitholibin@gmail.com</p>

                <div class="map-container mt-3">
                    <iframe src="https://maps.google.com/maps?q=Mi+Raudlatut+Tholibin+Sidorahayu+Buay+Pemaca+OKU+Selatan&t=&z=15&ie=UTF8&iwloc=&output=embed" width="100%" height="250" style="border:0; border-radius:8px;" allowfullscreen="" loading="lazy"></iframe>
                    <div class="mt-2">
                        <a href="https://maps.app.goo.gl/4dJH2UyjRN2HGoDj8" target="_blank" class="btn btn-outline-primary btn-sm">Buka di Google Maps</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h3>Kirim Pesan</h3>
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form action="{{ url('/contact') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Pesan</label>
                        <textarea name="message" class="form-control" rows="4" required></textarea>
                    </div>
                    <button class="btn btn-primary">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
