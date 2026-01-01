@extends('layouts.app')

@section('content')

<div class="untree_co-hero inner-page overlay" style="background-color: #0b7a54; background-position: center 60%; background-size: cover; min-height: 420px;">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <h1 class="mb-4 heading text-white" data-aos="fade-up" data-aos-delay="100">Kalender Akademik</h1>
                        <p class="text-white" data-aos="fade-up" data-aos-delay="200">Jadwal kegiatan akademik dan libur sekolah</p>

                        <nav class="hero-breadcrumb" aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Kalender Akademik</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hero-breadcrumb .breadcrumb { background: rgba(255,255,255,0.9); padding: 0.6rem 1rem; border-radius: 6px; }
.hero-breadcrumb .breadcrumb .breadcrumb-item a { color: #0b7a54 !important; text-decoration: none; transition: color .15s ease; }
.hero-breadcrumb .breadcrumb .breadcrumb-item a:hover { color: #084f36 !important; text-decoration: underline; }
.hero-breadcrumb .breadcrumb .breadcrumb-item.active { color: #084f36 !important; font-weight:600; }

.calendar-card {
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    border-left: 5px solid;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.calendar-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.calendar-card.event { border-left-color: #1fc07a; }
.calendar-card.holiday { border-left-color: #dc3545; }
.calendar-card.exam { border-left-color: #ffc107; }
.calendar-card.registration { border-left-color: #17a2b8; }

.calendar-date {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 10px;
    padding: 1rem;
    text-align: center;
    min-width: 100px;
}

.calendar-date .day {
    font-size: 2rem;
    font-weight: bold;
    line-height: 1;
}

.calendar-date .month {
    font-size: 0.9rem;
    text-transform: uppercase;
}

.calendar-content h4 {
    color: #2c3e50;
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.calendar-content p {
    color: #6c757d;
    margin-bottom: 0.5rem;
}

.category-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
}

.category-badge.event { background: #e7f9f0; color: #1fc07a; }
.category-badge.holiday { background: #ffe5e5; color: #dc3545; }
.category-badge.exam { background: #fff8e5; color: #ffc107; }
.category-badge.registration { background: #e5f5f9; color: #17a2b8; }
</style>

<div class="untree_co-section">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center" data-aos="fade-up" data-aos-delay="0">
                <h2 class="line-bottom text-center mb-4">Kalender Akademik Tahun Ajaran 2025/2026</h2>
                <p class="lead">Berikut adalah jadwal kegiatan akademik, libur nasional, dan kegiatan sekolah lainnya untuk tahun ajaran ini.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                @forelse($calendars as $calendar)
                    <div class="calendar-card {{ $calendar->category }}" data-aos="fade-up" data-aos-delay="100">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <div class="calendar-date" style="background: {{ $calendar->color }};">
                                    <div class="day">{{ $calendar->start_date->format('d') }}</div>
                                    <div class="month">{{ $calendar->start_date->format('M Y') }}</div>
                                    @if($calendar->end_date && $calendar->end_date != $calendar->start_date)
                                        <div class="mt-2" style="font-size: 0.8rem;">s/d</div>
                                        <div class="day">{{ $calendar->end_date->format('d') }}</div>
                                        <div class="month">{{ $calendar->end_date->format('M Y') }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-10">
                                <div class="calendar-content">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h4>{{ $calendar->title }}</h4>
                                        <span class="category-badge {{ $calendar->category }}">
                                            @if($calendar->category == 'event') Event
                                            @elseif($calendar->category == 'holiday') Libur
                                            @elseif($calendar->category == 'exam') Ujian
                                            @elseif($calendar->category == 'registration') Pendaftaran
                                            @endif
                                        </span>
                                    </div>
                                    @if($calendar->description)
                                        <p>{{ $calendar->description }}</p>
                                    @endif
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $calendar->start_date->format('d F Y') }}
                                        @if($calendar->end_date && $calendar->end_date != $calendar->start_date)
                                            - {{ $calendar->end_date->format('d F Y') }}
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada data kalender akademik</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Legend -->
        <div class="row mt-5">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Keterangan:</h5>
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <span class="category-badge event me-2">Event</span> Kegiatan Sekolah
                            </div>
                            <div class="col-md-3 mb-2">
                                <span class="category-badge holiday me-2">Libur</span> Hari Libur
                            </div>
                            <div class="col-md-3 mb-2">
                                <span class="category-badge exam me-2">Ujian</span> Ujian/Tes
                            </div>
                            <div class="col-md-3 mb-2">
                                <span class="category-badge registration me-2">Pendaftaran</span> PPDB
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
