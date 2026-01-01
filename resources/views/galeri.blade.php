@extends('layouts.app')

@section('content')

<div class="untree_co-hero inner-page overlay" style="background-image: url('{{ asset('asset/images/guru.jpeg') }}'); background-position: center 60%; background-size: cover; min-height: 320px;">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <h1 class="mb-4 heading text-white" data-aos="fade-up" data-aos-delay="100">Galeri Foto</h1>
                        <p class="text-white" data-aos="fade-up" data-aos-delay="200">Dokumentasi kegiatan dan momen sekolah</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section">
    <div class="container">
        <div class="row mb-5" data-aos="fade-up">
            <div class="col-lg-12">
                <h2 class="line-bottom mb-4">Galeri</h2>
                <p class="text-muted">Klik gambar untuk melihat ukuran penuh.</p>
            </div>
        </div>

        <!-- Filter Categories -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary active" onclick="filterGallery('all')">Semua</button>
                    <button type="button" class="btn btn-outline-primary" onclick="filterGallery('kegiatan')">Kegiatan</button>
                    <button type="button" class="btn btn-outline-primary" onclick="filterGallery('fasilitas')">Fasilitas</button>
                    <button type="button" class="btn btn-outline-primary" onclick="filterGallery('prestasi')">Prestasi</button>
                    <button type="button" class="btn btn-outline-primary" onclick="filterGallery('ekstrakurikuler')">Ekstrakurikuler</button>
                </div>
            </div>
        </div>

        <style>
        .gallery-item { 
            position: relative; 
            overflow: hidden; 
            border-radius: 12px; 
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .gallery-item img { 
            transition: transform 0.3s ease; 
            width: 100%; 
            height: 250px;
            object-fit: cover;
            display: block; 
        }
        .gallery-item:hover img { transform: scale(1.1); }
        .gallery-overlay { 
            position: absolute; 
            top: 0; 
            left: 0; 
            right: 0; 
            bottom: 0; 
            background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.7)); 
            display:flex; 
            flex-direction: column;
            align-items:center; 
            justify-content:flex-end; 
            opacity:0; 
            transition: opacity .3s ease;
            padding: 1rem;
        }
        .gallery-item:hover .gallery-overlay { opacity: 1; }
        .gallery-overlay .title { 
            color: #fff; 
            font-size: 1rem; 
            font-weight: 600;
            margin-bottom: 0.5rem;
            text-align: center;
        }
        .gallery-overlay .category { 
            color: #fff; 
            font-size: 0.85rem;
            background: rgba(31, 192, 122, 0.8);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
        }
        </style>

        <div class="row" id="galleryContainer">
            @forelse($galleries as $gallery)
                <div class="col-6 col-md-4 col-lg-3 mb-4 gallery-card" data-category="{{ $gallery->category }}" data-aos="zoom-in">
                    <div class="gallery-item" onclick="viewImage('{{ asset($gallery->image_path) }}', '{{ $gallery->title }}', '{{ $gallery->description }}')">
                        <img src="{{ asset($gallery->image_path) }}" alt="{{ $gallery->title }}">
                        <div class="gallery-overlay">
                            <div class="title">{{ $gallery->title }}</div>
                            <div class="category">{{ ucfirst($gallery->category) }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-images fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada foto di galeri</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Modal for Full Image -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="" class="img-fluid" style="max-height: 70vh;">
                <p id="imageDescription" class="mt-3"></p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function viewImage(src, title, description) {
    document.getElementById('modalImage').src = src;
    document.getElementById('imageTitle').textContent = title;
    document.getElementById('imageDescription').textContent = description || '';
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}

function filterGallery(category) {
    const cards = document.querySelectorAll('.gallery-card');
    const buttons = document.querySelectorAll('.btn-group button');
    
    // Update active button
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Filter cards
    cards.forEach(card => {
        if (category === 'all' || card.dataset.category === category) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>

@endsection
