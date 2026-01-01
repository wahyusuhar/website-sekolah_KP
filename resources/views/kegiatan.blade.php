@extends('layouts.app')

@section('content')

<div class="untree_co-hero inner-page overlay" style="background-image: url('{{ asset('asset/images/img-school-2-min.jpg') }}'); background-position: center 60%; background-size: cover; min-height: 320px;">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12 text-center">
                <h1 class="mb-4 heading text-white">Kegiatan Sekolah</h1>
                <p class="text-white">Kegiatan ekstrakurikuler, lomba, dan acara tahunan sekolah.</p>
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-12">
                <h2 class="line-bottom mb-4">Kegiatan Terbaru</h2>
            </div>
        </div>

        <div class="row">
            @forelse($activities as $activity)
                <div class="col-lg-6 mb-4" data-aos="fade-up">
                    <div class="card h-100 shadow-sm">
                        @if($activity->image_path)
                            <img src="{{ asset($activity->image_path) }}" class="card-img-top" alt="{{ $activity->title }}" style="height: 250px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                                <i class="fas fa-calendar-check fa-3x text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <div class="mb-2">
                                <span class="badge bg-info">{{ ucfirst($activity->category) }}</span>
                                <small class="text-muted ms-2">
                                    <i class="fas fa-calendar me-1"></i>{{ $activity->date->format('d F Y') }}
                                </small>
                            </div>
                            <h4 class="card-title">{{ $activity->title }}</h4>
                            @if($activity->location)
                                <p class="text-muted small">
                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $activity->location }}
                                </p>
                            @endif
                            <p class="card-text">{{ $activity->excerpt }}</p>
                            @if($activity->content)
                                <button class="btn btn-sm btn-primary" onclick="showActivityDetail({{ $activity->id }}, '{{ addslashes($activity->title) }}', '{{ addslashes($activity->content) }}', '{{ $activity->image_path ? asset($activity->image_path) : '' }}')">
                                    Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada kegiatan yang dipublikasikan</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Modal for Activity Detail -->
<div class="modal fade" id="activityModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="modalImageContainer" class="mb-3 text-center" style="display: none;">
                    <img id="modalImage" src="" alt="" class="img-fluid" style="max-height: 400px;">
                </div>
                <div id="modalContent"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showActivityDetail(id, title, content, imagePath) {
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalContent').innerHTML = '<p>' + content.replace(/\n/g, '<br>') + '</p>';
    
    if (imagePath) {
        document.getElementById('modalImageContainer').style.display = 'block';
        document.getElementById('modalImage').src = imagePath;
    } else {
        document.getElementById('modalImageContainer').style.display = 'none';
    }
    
    new bootstrap.Modal(document.getElementById('activityModal')).show();
}
</script>

@endsection
