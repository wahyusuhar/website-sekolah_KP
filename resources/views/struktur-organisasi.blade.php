@extends('layouts.app')

@section('content')

<div class="untree_co-hero overlay" style="background-image: linear-gradient(rgba(49, 106, 230, 0.55), rgba(29, 214, 60, 0.55)), url('{{ asset('asset/images/bg sek 1.jpg') }}');">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <h1 class="mb-4 heading text-white" data-aos="fade-up" data-aos-delay="100">Struktur Organisasi</h1>
                        <p class="text-white" data-aos="fade-up" data-aos-delay="200">Mengenal tim pengajar dan staf Mi Raudlatut Tholibin</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10 text-center">
                <h2 class="line-bottom mb-4" data-aos="fade-up">Struktur Organisasi Sekolah</h2>
                <p class="text-muted" data-aos="fade-up" data-aos-delay="100">Tim yang memimpin dan mengelola Mi Raudlatut Tholibin</p>
            </div>
        </div>

        <div class="row justify-content-center">
            @forelse($structures as $index => $structure)
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="staff-card text-center">
                        <div class="staff-image">
                            @if($structure->photo_path)
                                <img src="{{ asset($structure->photo_path) }}" alt="{{ $structure->name }}" class="img-fluid rounded-circle">
                            @else
                                <div class="img-fluid rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 200px; height: 200px; margin: 0 auto;">
                                    <i class="fas fa-user fa-4x text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="staff-info">
                            <h4 class="mb-1">{{ $structure->name }}</h4>
                            <p class="text-primary mb-2">{{ $structure->position }}</p>
                            @if($structure->email || $structure->phone)
                                <div class="contact-info text-muted small mb-2">
                                    @if($structure->email)
                                        <p class="mb-1"><i class="fas fa-envelope me-1"></i> {{ $structure->email }}</p>
                                    @endif
                                    @if($structure->phone)
                                        <p class="mb-1"><i class="fas fa-phone me-1"></i> {{ $structure->phone }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Data struktur organisasi belum tersedia</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<style>
.staff-card {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%;
}

.staff-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.staff-image {
    margin-bottom: 1.5rem;
}

.staff-image img {
    width: 200px;
    height: 200px;
    object-fit: cover;
    border: 5px solid #f8f9fa;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.staff-info h4 {
    color: #2c3e50;
    font-weight: 600;
}

.staff-info .text-primary {
    font-weight: 500;
    font-size: 1.1rem;
}

.contact-info {
    background: #f8f9fa;
    padding: 0.75rem;
    border-radius: 8px;
    margin-top: 1rem;
}

@media (max-width: 768px) {
    .staff-card {
        padding: 1.5rem;
    }
    
    .staff-image img {
        width: 150px;
        height: 150px;
    }
}
</style>

@endsection
