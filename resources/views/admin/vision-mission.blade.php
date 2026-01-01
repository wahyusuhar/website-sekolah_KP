@extends('layouts.admin')

@section('title', 'Kelola Visi & Misi')
@section('page-title', 'Kelola Visi & Misi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="chart-container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('admin.vision-mission.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label for="vision" class="form-label">
                        <i class="fas fa-eye text-primary me-2"></i>
                        <strong>Visi Sekolah</strong>
                    </label>
                    <textarea 
                        class="form-control @error('vision') is-invalid @enderror" 
                        id="vision" 
                        name="vision" 
                        rows="5" 
                        placeholder="Masukkan visi sekolah..."
                        required>{{ old('vision', $visionMission->vision ?? '') }}</textarea>
                    @error('vision')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Visi adalah tujuan jangka panjang sekolah</small>
                </div>

                <div class="mb-4">
                    <label for="mission" class="form-label">
                        <i class="fas fa-bullseye text-success me-2"></i>
                        <strong>Misi Sekolah</strong>
                    </label>
                    <textarea 
                        class="form-control @error('mission') is-invalid @enderror" 
                        id="mission" 
                        name="mission" 
                        rows="10" 
                        placeholder="Masukkan misi sekolah (pisahkan dengan enter untuk setiap poin)..."
                        required>{{ old('mission', $visionMission->mission ?? '') }}</textarea>
                    @error('mission')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Misi adalah langkah-langkah untuk mencapai visi. Pisahkan setiap poin dengan enter.</small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <a href="{{ url('/visi-misi') }}" class="btn btn-info" target="_blank">
                        <i class="fas fa-eye me-2"></i>Lihat di Website
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Preview Section -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="chart-container">
            <h5 class="mb-3"><i class="fas fa-eye text-primary me-2"></i>Preview Visi</h5>
            <div class="preview-box" id="visionPreview">
                <p class="text-muted">Preview visi akan muncul di sini...</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="chart-container">
            <h5 class="mb-3"><i class="fas fa-bullseye text-success me-2"></i>Preview Misi</h5>
            <div class="preview-box" id="missionPreview">
                <p class="text-muted">Preview misi akan muncul di sini...</p>
            </div>
        </div>
    </div>
</div>

<style>
.preview-box {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 8px;
    min-height: 150px;
    border-left: 4px solid #1fc07a;
}

.preview-box p {
    margin-bottom: 0.5rem;
    line-height: 1.8;
}

.preview-box ul {
    padding-left: 1.5rem;
}

.preview-box li {
    margin-bottom: 0.5rem;
}
</style>

@push('scripts')
<script>
    // Live preview
    document.getElementById('vision').addEventListener('input', function() {
        const visionText = this.value;
        const preview = document.getElementById('visionPreview');
        
        if (visionText.trim()) {
            preview.innerHTML = '<p>' + visionText.replace(/\n/g, '<br>') + '</p>';
        } else {
            preview.innerHTML = '<p class="text-muted">Preview visi akan muncul di sini...</p>';
        }
    });

    document.getElementById('mission').addEventListener('input', function() {
        const missionText = this.value;
        const preview = document.getElementById('missionPreview');
        
        if (missionText.trim()) {
            const missions = missionText.split('\n').filter(m => m.trim());
            let html = '<ul>';
            missions.forEach(mission => {
                html += '<li>' + mission + '</li>';
            });
            html += '</ul>';
            preview.innerHTML = html;
        } else {
            preview.innerHTML = '<p class="text-muted">Preview misi akan muncul di sini...</p>';
        }
    });

    // Trigger initial preview
    document.getElementById('vision').dispatchEvent(new Event('input'));
    document.getElementById('mission').dispatchEvent(new Event('input'));
</script>
@endpush
@endsection
