@extends('layouts.dashboard')
@section('title', 'Kelas')
@section('page-title', 'Manajemen Kelas')
@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="widget-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-school me-2 text-primary"></i>Daftar Kelas</h6>
            <div class="row g-3">
                @foreach($classrooms as $cls)
                <div class="col-md-4 col-6">
                    <div class="p-3 rounded border text-center">
                        <div class="fw-bold fs-5 text-primary">{{ $cls->name }}</div>
                        <small class="text-muted">{{ $cls->department->code ?? '-' }}</small><br>
                        <span class="badge bg-light text-dark mt-1"><i class="fas fa-users me-1"></i>{{ $cls->students->count() }} siswa</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="widget-card p-4">
            <h6 class="fw-bold mb-3"><i class="fas fa-plus me-2 text-success"></i>Tambah Kelas</h6>
            <form method="POST" action="{{ route('admin.classrooms.store') }}">
                @csrf
                <div class="mb-3"><label class="form-label">Nama Kelas</label><input type="text" name="name" class="form-control" placeholder="X TKJ 1" required></div>
                <div class="mb-3"><label class="form-label">Tingkat</label><select name="grade" class="form-select"><option value="X">X</option><option value="XI">XI</option><option value="XII">XII</option></select></div>
                <div class="mb-3"><label class="form-label">Jurusan</label><select name="department_id" class="form-select">@foreach(\App\Models\Department::all() as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label">Wali Kelas</label><select name="homeroom_teacher_id" class="form-select"><option value="">Pilih Guru</option>@foreach(\App\Models\User::where('role','guru')->get() as $g)<option value="{{ $g->id }}">{{ $g->name }}</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label">Kapasitas</label><input type="number" name="capacity" class="form-control" value="36"></div>
                <button type="submit" class="btn-primary-portal w-100"><i class="fas fa-save me-2"></i>Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
