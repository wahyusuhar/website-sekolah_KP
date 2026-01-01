@extends('layouts.admin')

@section('title', 'Kelola Pengumuman')
@section('page-title', 'Kelola Pengumuman')

@section('content')
<div class="row">
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Add New Announcement Button -->
        <div class="chart-container mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Pengumuman</h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus me-2"></i>Tambah Pengumuman
                </button>
            </div>
        </div>

        <!-- Announcements Table -->
        <div class="chart-container">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Tanggal</th>
                            <th>Penulis</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($announcements as $index => $announcement)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $announcement->title }}</td>
                            <td>{{ $announcement->date->format('d M Y') }}</td>
                            <td>{{ $announcement->author }}</td>
                            <td>
                                <span class="badge bg-{{ $announcement->is_published ? 'success' : 'secondary' }}">
                                    {{ $announcement->is_published ? 'Dipublikasi' : 'Draft' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-info" onclick="viewAnnouncement({{ $announcement }})">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-warning" onclick="editAnnouncement({{ $announcement }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.announcements.delete', $announcement->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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
                            <td colspan="6" class="text-center text-muted">Belum ada pengumuman</td>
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
            <form action="{{ route('admin.announcements.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pengumuman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul Pengumuman</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ringkasan</label>
                        <textarea class="form-control" name="excerpt" rows="3" required placeholder="Ringkasan singkat pengumuman..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konten Lengkap</label>
                        <textarea class="form-control" name="content" rows="5" placeholder="Isi lengkap pengumuman (opsional)..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" class="form-control" name="date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Penulis</label>
                            <input type="text" class="form-control" name="author" value="Admin">
                        </div>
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
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Pengumuman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul Pengumuman</label>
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
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" class="form-control" name="date" id="edit_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Penulis</label>
                            <input type="text" class="form-control" name="author" id="edit_author">
                        </div>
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
                <div class="mb-3">
                    <small class="text-muted">
                        <i class="fas fa-calendar me-1"></i><span id="view_date"></span> | 
                        <i class="fas fa-user ms-2 me-1"></i><span id="view_author"></span>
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
function editAnnouncement(announcement) {
    document.getElementById('editForm').action = `/admin/announcements/${announcement.id}`;
    document.getElementById('edit_title').value = announcement.title;
    document.getElementById('edit_excerpt').value = announcement.excerpt;
    document.getElementById('edit_content').value = announcement.content || '';
    document.getElementById('edit_date').value = announcement.date;
    document.getElementById('edit_author').value = announcement.author;
    document.getElementById('edit_is_published').checked = announcement.is_published;
    
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function viewAnnouncement(announcement) {
    document.getElementById('view_title').textContent = announcement.title;
    document.getElementById('view_date').textContent = new Date(announcement.date).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });
    document.getElementById('view_author').textContent = announcement.author;
    document.getElementById('view_excerpt').textContent = announcement.excerpt;
    document.getElementById('view_content').textContent = announcement.content || 'Tidak ada konten lengkap';
    
    new bootstrap.Modal(document.getElementById('viewModal')).show();
}
</script>
@endpush
@endsection
