@extends('layouts.admin')

@section('title', 'Kelola Struktur Organisasi')
@section('page-title', 'Kelola Struktur Organisasi')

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
                <h5 class="mb-0">Daftar Anggota Organisasi</h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus me-2"></i>Tambah Anggota
                </button>
            </div>
        </div>

        <div class="row">
            @forelse($structures as $structure)
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card h-100 text-center">
                        @if($structure->photo_path)
                            <img src="{{ asset($structure->photo_path) }}" class="card-img-top" alt="{{ $structure->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-user fa-3x text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h6 class="card-title mb-1">{{ $structure->name }}</h6>
                            <p class="text-primary small mb-2">{{ $structure->position }}</p>
                            @if($structure->email || $structure->phone)
                                <p class="text-muted small mb-2">
                                    @if($structure->email)
                                        <i class="fas fa-envelope"></i> {{ $structure->email }}<br>
                                    @endif
                                    @if($structure->phone)
                                        <i class="fas fa-phone"></i> {{ $structure->phone }}
                                    @endif
                                </p>
                            @endif
                            <div class="mb-2">
                                <span class="badge bg-secondary">Urutan: {{ $structure->order }}</span>
                                <span class="badge bg-{{ $structure->is_active ? 'success' : 'secondary' }}">
                                    {{ $structure->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <button class="btn btn-sm btn-outline-warning" onclick="editStructure({{ $structure }})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.organization-structure.delete', $structure->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada data struktur organisasi</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.organization-structure.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Anggota Organisasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jabatan</label>
                        <input type="text" class="form-control" name="position" required placeholder="Contoh: Kepala Sekolah">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Upload Foto (Opsional)</label>
                        <input type="file" class="form-control" name="photo" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG. Maksimal 2MB</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email (Opsional)</label>
                        <input type="email" class="form-control" name="email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telepon (Opsional)</label>
                        <input type="text" class="form-control" name="phone">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Urutan Tampilan</label>
                        <input type="number" class="form-control" name="order" value="0" min="0">
                        <small class="text-muted">Semakin kecil angka, semakin awal ditampilkan</small>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                            <label class="form-check-label">Aktif</label>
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
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Anggota Organisasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="name" id="edit_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jabatan</label>
                        <input type="text" class="form-control" name="position" id="edit_position" required>
                    </div>
                    <div class="mb-3" id="current_photo_container" style="display: none;">
                        <label class="form-label">Foto Saat Ini</label>
                        <div>
                            <img id="edit_current_photo" src="" alt="Current" class="img-thumbnail" style="max-height: 150px;">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Upload Foto Baru (Opsional)</label>
                        <input type="file" class="form-control" name="photo" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email (Opsional)</label>
                        <input type="email" class="form-control" name="email" id="edit_email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telepon (Opsional)</label>
                        <input type="text" class="form-control" name="phone" id="edit_phone">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Urutan Tampilan</label>
                        <input type="number" class="form-control" name="order" id="edit_order" min="0">
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active" value="1">
                            <label class="form-check-label">Aktif</label>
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

@push('scripts')
<script>
function editStructure(structure) {
    document.getElementById('editForm').action = `/admin/organization-structure/${structure.id}`;
    document.getElementById('edit_name').value = structure.name;
    document.getElementById('edit_position').value = structure.position;
    document.getElementById('edit_email').value = structure.email || '';
    document.getElementById('edit_phone').value = structure.phone || '';
    document.getElementById('edit_order').value = structure.order;
    document.getElementById('edit_is_active').checked = structure.is_active;
    
    if (structure.photo_path) {
        document.getElementById('current_photo_container').style.display = 'block';
        document.getElementById('edit_current_photo').src = `/${structure.photo_path}`;
    } else {
        document.getElementById('current_photo_container').style.display = 'none';
    }
    
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
@endpush
@endsection
