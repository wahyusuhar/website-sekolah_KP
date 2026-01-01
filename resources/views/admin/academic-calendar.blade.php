@extends('layouts.admin')

@section('title', 'Kelola Kalender Akademik')
@section('page-title', 'Kelola Kalender Akademik')

@section('content')
<div class="row">
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Add New Event Button -->
        <div class="chart-container mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Kalender Akademik</h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus me-2"></i>Tambah Event
                </button>
            </div>
        </div>

        <!-- Calendar Events Table -->
        <div class="chart-container">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($calendars as $index => $calendar)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="badge me-2" style="background-color: {{ $calendar->color }}; width: 12px; height: 12px; padding: 0;"></span>
                                    {{ $calendar->title }}
                                </div>
                            </td>
                            <td>{{ $calendar->start_date->format('d M Y') }}</td>
                            <td>{{ $calendar->end_date ? $calendar->end_date->format('d M Y') : '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $calendar->category == 'holiday' ? 'danger' : ($calendar->category == 'exam' ? 'warning' : 'info') }}">
                                    {{ ucfirst($calendar->category) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $calendar->is_active ? 'success' : 'secondary' }}">
                                    {{ $calendar->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning" onclick="editCalendar({{ $calendar }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.academic-calendar.delete', $calendar->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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
                            <td colspan="7" class="text-center text-muted">Belum ada data kalender akademik</td>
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
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.academic-calendar.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Event Kalender</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul Event</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" name="start_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" class="form-control" name="end_date">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="category" required>
                                <option value="event">Event</option>
                                <option value="holiday">Libur</option>
                                <option value="exam">Ujian</option>
                                <option value="registration">Pendaftaran</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Warna</label>
                            <input type="color" class="form-control" name="color" value="#1fc07a">
                        </div>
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
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Event Kalender</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul Event</label>
                        <input type="text" class="form-control" name="title" id="edit_title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" id="edit_description" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" name="start_date" id="edit_start_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" class="form-control" name="end_date" id="edit_end_date">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="category" id="edit_category" required>
                                <option value="event">Event</option>
                                <option value="holiday">Libur</option>
                                <option value="exam">Ujian</option>
                                <option value="registration">Pendaftaran</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Warna</label>
                            <input type="color" class="form-control" name="color" id="edit_color">
                        </div>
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
function editCalendar(calendar) {
    document.getElementById('editForm').action = `/admin/academic-calendar/${calendar.id}`;
    document.getElementById('edit_title').value = calendar.title;
    document.getElementById('edit_description').value = calendar.description || '';
    document.getElementById('edit_start_date').value = calendar.start_date;
    document.getElementById('edit_end_date').value = calendar.end_date || '';
    document.getElementById('edit_category').value = calendar.category;
    document.getElementById('edit_color').value = calendar.color;
    document.getElementById('edit_is_active').checked = calendar.is_active;
    
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
@endpush
@endsection
