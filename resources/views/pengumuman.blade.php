@extends('layouts.app')

@section('content')

<style>
/* --- STYLE KARTU PENGUMUMAN --- */
.announcement-card{
    border:1px solid #0a0a0aff;
    transition: box-shadow .18s ease, transform .18s ease, border-color .18s ease;
}
.announcement-card:hover{
    box-shadow: 0 10px 24px rgba(31,192,122,0.10);
    transform: translateY(-6px);
    border-color: #1fc07a;
}
.announcement-card .card-title a{
    color: #1fc07a;
    transition: color .15s ease;
    text-decoration: none;
}
.sidebar .card{
    transition: box-shadow .15s ease, transform .12s ease;
}
.sidebar .card:hover{
    box-shadow: 0 6px 14px rgba(0,0,0,0.06);
    transform: translateY(-3px);
}
.sidebar a{ color: #1fc07a; }
.sidebar a:hover{ color: #0e9b5f; text-decoration: underline; }

@media (max-width: 767px){
    .js-clone-nav{ display:none !important; }
}

/* --- PERBAIKAN DROPDOWN --- */
/* 1. Kondisi Normal */
.site-nav .site-navigation .site-menu .has-children .dropdown > li > a {
    color: #333333 !important; 
    background: transparent !important;
}
.site-nav .site-navigation .site-menu .has-children .dropdown > li > a:hover {
    color: #1fc07a !important; 
    background: #f8f9fa !important;
}

/* 2. Kondisi Sticky (SAAT DI-SCROLL) */
.sticky-wrapper.is-sticky .site-navbar .site-menu .has-children .dropdown > li > a {
    color: #333333 !important;
}
.sticky-wrapper.is-sticky .site-navbar .site-menu .has-children .dropdown > li > a:hover {
    color: #1fc07a !important;
    background-color: #f8f9fa !important;
}
.sticky-wrapper.is-sticky .site-navbar .site-menu .has-children .dropdown > li.active > a {
    color: #ffffff !important;
    background-color: #1fc07a !important;
}
</style>

<div class="untree_co-hero overlay" style="background-image: url('{{ asset('asset/images/bg sek 1.jpeg') }}');">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12">
               <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        {{-- FIX H1: Menggunakan style inline untuk memaksa warna --}}
                        <h1 class="mb-5 heading" data-aos="fade-up" style="color: #000000 !important; text-shadow: none;">
                            Pengumuman
                        </h1>
                        <p class="mb-0" data-aos="fade-up" data-aos-delay="300">
                            <a class="btn btn-secondary" href="#daftar-pengumuman">Lihat Pengumuman</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section" id="daftar-pengumuman">
    <div class="container">
        <div class="row">
            <main class="col-md-8">
                @forelse($announcements as $announcement)
                    <article class="card mb-3 announcement-card">
                        <div class="card-body">
                            <h4 class="card-title">{{ $announcement->title }}</h4>
                            <p class="text-muted small">
                                <i class="fas fa-calendar me-1"></i>{{ $announcement->date ? $announcement->date->format('d F Y') : '-' }} | 
                                <i class="fas fa-user ms-2 me-1"></i>{{ $announcement->author }}
                            </p>
                            <p>{{Str::limit($announcement->excerpt, 100) }}</p>
                            
                            @if($announcement->content)
                                <div id="raw-content-{{ $announcement->id }}" class="d-none">
                                    {!! $announcement->content !!}
                                </div>

                                <button type="button" 
                                        class="btn btn-sm btn-primary btn-open-modal" 
                                        data-title="{{ $announcement->title }}"
                                        data-target-id="{{ $announcement->id }}">
                                    Selengkapnya
                                </button>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tidak ada pengumuman saat ini.</p>
                    </div>
                @endforelse
            </main>

            <aside class="col-md-4 sidebar">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="mb-2">Arsip</h5>
                        <ul class="list-unstyled">
                            <li><a href="#">Oktober 2025 (3)</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-2">Kontak</h5>
                        <p>Administrator Sekolah<br>Telp: (021) 123-4567</p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

{{-- MODAL STRUCTURE --}}
<div class="modal fade" id="contentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Judul Pengumuman</h5>
                
                {{-- TOMBOL TUTUP HEADER (X) --}}
                {{-- Kita pasang data-dismiss (BS4) DAN data-bs-dismiss (BS5) agar kompatibel keduanya --}}
                {{-- Class 'close' ditambahkan untuk dukungan style BS4 lama --}}
                <button type="button" class="btn-close close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="d-none d-sm-block">&times;</span> {{-- Simbol X untuk BS4 --}}
                </button>
            </div>
            <div class="modal-body" id="modalContent">
                </div>
            <div class="modal-footer">
                {{-- TOMBOL TUTUP FOOTER --}}
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.btn-open-modal');
    const myModalEl = document.getElementById('contentModal');
    let myModal;
    
    // 1. Inisialisasi Modal (Support BS5)
    if(typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        myModal = new bootstrap.Modal(myModalEl);
    }

    // 2. Event Listener Tombol Buka
    buttons.forEach(button => {
        button.addEventListener('click', function () {
            const title = this.getAttribute('data-title');
            const id = this.getAttribute('data-target-id');
            const rawContentDiv = document.getElementById('raw-content-' + id);
            const content = rawContentDiv ? rawContentDiv.innerHTML : 'Konten tidak ditemukan';

            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalContent').innerHTML = content;

            // Logic Buka Modal
            if(myModal) {
                myModal.show();
            } else if(typeof $ !== 'undefined') {
                // Fallback ke jQuery/BS4
                $('#contentModal').modal('show');
            } else {
                alert('Library Bootstrap JS tidak terdeteksi.');
            }
        });
    });

    // 3. JURUS PAMUNGKAS: Manual Close Event
    // Kode ini mencari semua tombol dengan atribut dismiss di dalam modal
    // dan memaksanya menutup modal ketika diklik.
    const closeButtons = myModalEl.querySelectorAll('[data-bs-dismiss="modal"], [data-dismiss="modal"]');
    
    closeButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault(); // Mencegah perilaku default jika ada
            
            if(myModal) {
                myModal.hide(); // Cara BS5
            } 
            
            if(typeof $ !== 'undefined') {
                $('#contentModal').modal('hide'); // Cara BS4 / jQuery
            }
        });
    });
});
</script>

@endsection