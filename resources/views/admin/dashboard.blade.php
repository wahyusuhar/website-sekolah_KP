@extends('layouts.admin')

@section('title', 'Dashboard Admin - Pengelola Website')
@section('page-title', 'Dashboard Pengelola Website')

@section('content')
<div class="row">
    <!-- Statistics Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card primary">
            <div class="d-flex align-items-center">
                <div class="icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="ms-3">
                    <div class="text-muted small">Total Halaman</div>
                    <div class="h4 mb-0">{{ $stats['total_pages'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card info">
            <div class="d-flex align-items-center">
                <div class="icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="ms-3">
                    <div class="text-muted small">Pengumuman</div>
                    <div class="h4 mb-0">{{ $stats['total_announcements'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card warning">
            <div class="d-flex align-items-center">
                <div class="icon">
                    <i class="fas fa-images"></i>
                </div>
                <div class="ms-3">
                    <div class="text-muted small">Foto Galeri</div>
                    <div class="h4 mb-0">{{ $stats['total_gallery_images'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card danger">
            <div class="d-flex align-items-center">
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="ms-3">
                    <div class="text-muted small">Pengunjung</div>
                    <div class="h4 mb-0">{{ $stats['total_visitors'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Chart Section -->
    <div class="col-lg-6">
        <div class="chart-container">
            <h5 class="mb-3">Statistik Pengunjung Website</h5>
            <div style="height: 250px;">
                <canvas id="visitorChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="col-lg-6">
        <div class="recent-activity">
            <h5 class="mb-3">Aktivitas Terbaru</h5>
            
            @foreach($recent_activities as $activity)
            <div class="activity-item">
                <div class="activity-icon bg-{{ $activity['color'] }} text-white">
                    <i class="{{ $activity['icon'] }}"></i>
                </div>
                <div>
                    <div class="fw-bold">{{ $activity['title'] }}</div>
                    <div class="text-muted small">{{ $activity['description'] }}</div>
                    <div class="text-muted small">{{ $activity['time'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="chart-container">
            <h5 class="mb-3">Kelola Konten Website</h5>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <a href="{{ url('/pengumuman') }}" class="btn btn-primary w-100 p-3">
                        <i class="fas fa-bullhorn fa-2x mb-2"></i><br>
                        Kelola Pengumuman
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="{{ url('/galeri') }}" class="btn btn-success w-100 p-3">
                        <i class="fas fa-images fa-2x mb-2"></i><br>
                        Kelola Galeri
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="{{ url('/kegiatan') }}" class="btn btn-info w-100 p-3">
                        <i class="fas fa-calendar-check fa-2x mb-2"></i><br>
                        Kelola Kegiatan
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="{{ url('/contact') }}" class="btn btn-warning w-100 p-3">
                        <i class="fas fa-envelope fa-2x mb-2"></i><br>
                        Pesan Masuk
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Content -->
<div class="row mt-4">
    <div class="col-12">
        <div class="chart-container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Konten Terbaru</h5>
                <a href="#" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Tipe</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Penulis</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recent_content as $index => $content)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $content['title'] }}</td>
                            <td>
                                <span class="badge bg-{{ $content['type'] == 'Pengumuman' ? 'primary' : ($content['type'] == 'Kegiatan' ? 'info' : 'warning') }}">
                                    {{ $content['type'] }}
                                </span>
                            </td>
                            <td>{{ $content['date'] }}</td>
                            <td>
                                <span class="badge bg-{{ $content['status'] == 'published' ? 'success' : 'secondary' }}">
                                    {{ $content['status'] == 'published' ? 'Dipublikasi' : 'Draft' }}
                                </span>
                            </td>
                            <td>{{ $content['author'] }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Visitor Chart
    const ctx = document.getElementById('visitorChart').getContext('2d');
    const visitorChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($visitor_statistics['labels']) !!},
            datasets: [{
                label: 'Pengunjung',
                data: {!! json_encode($visitor_statistics['data']) !!},
                backgroundColor: 'rgba(31, 192, 122, 0.1)',
                borderColor: '#1fc07a',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#1fc07a',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 50
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    displayColors: false
                }
            }
        }
    });
</script>
@endpush