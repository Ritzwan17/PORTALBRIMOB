@extends('layouts.dashboard')
@section('title', 'Tahun Ajaran')
@section('page-title', 'Manajemen Tahun Ajaran')
@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="widget-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-calendar-alt me-2 text-primary"></i>Daftar Tahun Ajaran</h6>
            <div class="table-portal">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Tahun Ajaran</th><th>Status</th><th>Semester</th></tr></thead>
                    <tbody>
                        @foreach($academicYears as $ay)
                        <tr>
                            <td class="fw-semibold">{{ $ay->name }}</td>
                            <td><span class="badge {{ $ay->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $ay->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td>{{ $ay->semesters->pluck('name')->join(', ') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="widget-card p-4">
            <h6 class="fw-bold mb-3"><i class="fas fa-plus me-2 text-success"></i>Tambah Tahun Ajaran</h6>
            <form method="POST" action="{{ route('admin.academic-years.store') }}">
                @csrf
                <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" placeholder="2025/2026" required></div>
                <div class="mb-3"><label class="form-label">Tanggal Mulai</label><input type="date" name="start_date" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Tanggal Selesai</label><input type="date" name="end_date" class="form-control" required></div>
                <div class="form-check mb-3"><input type="checkbox" name="is_active" class="form-check-input" id="ayActive" value="1"><label class="form-check-label" for="ayActive">Set sebagai aktif</label></div>
                <button type="submit" class="btn-primary-portal w-100"><i class="fas fa-save me-2"></i>Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
