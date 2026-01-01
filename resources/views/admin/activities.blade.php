@extends('layouts.admin')

@section('title', 'Kelola Kegiatan')
@section('page-title', 'Kelola Kegiatan Sekolah')

@section('content')
<div class="row">
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="chart-container mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Kegiatan</h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus me-2"></i>Tambah Kegiatan
                </button>
            </div>
        </div>

        <div class="chart-container">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Judul</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activities as $index => $activity)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($activity->image_path)
                                    <img src="{{ asset($activity->image_path) }}" alt="{{ $activity->title }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                                @else
                                    <div style="width: 60px; height: 60px; background: #e9ecef; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $activity->title }}</td>
                            <td>{{ $activity->date->format('d M Y') }}</td>
                            <td>{{ $activity->location ?? '-' }}</td>
                            <td><span class="badge bg-info">{{ ucfirst($activity->category) }}</span></td>
                            <td>
                                <span class="badge bg-{{ $activity->is_published ? 'success' : 'secondary' }}">
                                    {{ $activity->is_published ? 'Dipublikasi' : 'Draft' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-info" onclick="viewActivity({{ $activity }})">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-warning" onclick="editActivity({{ $activity }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.activities.delete', $activity->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Belum ada kegiatan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.activities.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kegiatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul Kegiatan</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ringkasan</label>
                        <textarea class="form-control" name="excerpt" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konten Lengkap</label>
                        <textarea class="form-control" name="content" rows="5"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Upload Foto (Opsional)</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" class="form-control" name="date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" class="form-control" name="location" placeholder="Contoh: Aula Sekolah">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" name="category" required>
                            <option value="umum">Umum</option>
                            <option value="akademik">Akademik</option>
                            <option value="olahraga">Olahraga</option>
                            <option value="seni">Seni & Budaya</option>
                            <option value="keagamaan">Keagamaan</option>
                            <option value="ekstrakurikuler">Ekstrakurikuler</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_published" value="1" checked>
                            <label class="form-check-label">Publikasikan</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kegiatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul Kegiatan</label>
                        <input type="text" class="form-control" name="title" id="edit_title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ringkasan</label>
                        <textarea class="form-control" name="excerpt" id="edit_excerpt" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konten Lengkap</label>
                        <textarea class="form-control" name="content" id="edit_content" rows="5"></textarea>
                    </div>
                    <div class="mb-3" id="current_image_container" style="display: none;">
                        <label class="form-label">Foto Saat Ini</label>
                        <div>
                            <img id="edit_current_image" src="" alt="Current" class="img-thumbnail" style="max-height: 150px;">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Upload Foto Baru (Opsional)</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" class="form-control" name="date" id="edit_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" class="form-control" name="location" id="edit_location">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" name="category" id="edit_category" required>
                            <option value="umum">Umum</option>
                            <option value="akademik">Akademik</option>
                            <option value="olahraga">Olahraga</option>
                            <option value="seni">Seni & Budaya</option>
                            <option value="keagamaan">Keagamaan</option>
                            <option value="ekstrakurikuler">Ekstrakurikuler</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_published" id="edit_is_published" value="1">
                            <label class="form-check-label">Publikasikan</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="view_title"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="view_image_container" class="mb-3 text-center" style="display: none;">
                    <img id="view_image" src="" alt="" class="img-fluid" style="max-height: 300px;">
                </div>
                <div class="mb-3">
                    <small class="text-muted">
                        <i class="fas fa-calendar me-1"></i><span id="view_date"></span> | 
                        <i class="fas fa-map-marker-alt ms-2 me-1"></i><span id="view_location"></span> |
                        <i class="fas fa-tag ms-2 me-1"></i><span id="view_category"></span>
                    </small>
                </div>
                <div class="mb-3">
                    <strong>Ringkasan:</strong>
                    <p id="view_excerpt"></p>
                </div>
                <div>
                    <strong>Konten Lengkap:</strong>
                    <p id="view_content"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function editActivity(activity) {
    document.getElementById('editForm').action = `/admin/activities/${activity.id}`;
    document.getElementById('edit_title').value = activity.title;
    document.getElementById('edit_excerpt').value = activity.excerpt;
    document.getElementById('edit_content').value = activity.content || '';
    document.getElementById('edit_date').value = activity.date;
    document.getElementById('edit_location').value = activity.location || '';
    document.getElementById('edit_category').value = activity.category;
    document.getElementById('edit_is_published').checked = activity.is_published;
    
    if (activity.image_path) {
        document.getElementById('current_image_container').style.display = 'block';
        document.getElementById('edit_current_image').src = `/${activity.image_path}`;
    } else {
        document.getElementById('current_image_container').style.display = 'none';
    }
    
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function viewActivity(activity) {
    document.getElementById('view_title').textContent = activity.title;
    document.getElementById('view_date').textContent = new Date(activity.date).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });
    document.getElementById('view_location').textContent = activity.location || 'Tidak disebutkan';
    document.getElementById('view_category').textContent = activity.category.charAt(0).toUpperCase() + activity.category.slice(1);
    document.getElementById('view_excerpt').textContent = activity.excerpt;
    document.getElementById('view_content').textContent = activity.content || 'Tidak ada konten lengkap';
    
    if (activity.image_path) {
        document.getElementById('view_image_container').style.display = 'block';
        document.getElementById('view_image').src = `/${activity.image_path}`;
    } else {
        document.getElementById('view_image_container').style.display = 'none';
    }
    
    new bootstrap.Modal(document.getElementById('viewModal')).show();
}
</script>
@endpush
@endsection
