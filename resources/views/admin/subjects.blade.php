@extends('layouts.dashboard')
@section('title', 'Mata Pelajaran')
@section('page-title', 'Manajemen Mata Pelajaran')
@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="widget-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-book me-2 text-primary"></i>Daftar Mapel</h6>
            <div class="table-portal">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Kode</th><th>Nama</th><th>Tipe</th><th>KKM</th></tr></thead>
                    <tbody>
                        @foreach($subjects as $s)
                        <tr><td><code>{{ $s->code }}</code></td><td class="fw-semibold">{{ $s->name }}</td><td><span class="badge bg-{{ $s->type === 'produktif' ? 'primary' : ($s->type === 'normatif' ? 'info' : 'warning') }}">{{ ucfirst($s->type) }}</span></td><td>{{ $s->passing_grade }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="widget-card p-4">
            <h6 class="fw-bold mb-3"><i class="fas fa-plus me-2 text-success"></i>Tambah Mapel</h6>
            <form method="POST" action="{{ route('admin.subjects.store') }}">
                @csrf
                <div class="mb-3"><label class="form-label">Kode</label><input type="text" name="code" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Tipe</label><select name="type" class="form-select"><option value="normatif">Normatif</option><option value="adaptif">Adaptif</option><option value="produktif">Produktif</option></select></div>
                <div class="mb-3"><label class="form-label">KKM</label><input type="number" name="passing_grade" class="form-control" value="75"></div>
                <button type="submit" class="btn-primary-portal w-100"><i class="fas fa-save me-2"></i>Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
