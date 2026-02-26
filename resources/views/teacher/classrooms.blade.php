@extends('layouts.dashboard')
@section('title', 'Kelas Saya')
@section('page-title', 'Kelas yang Diampu')
@section('content')
<div class="row g-4">
    @foreach($classrooms as $cls)
    <div class="col-md-4">
        <div class="widget-card p-4">
            <h5 class="fw-bold mb-2"><i class="fas fa-chalkboard me-2 text-primary"></i>{{ $cls->name }}</h5>
            <p class="text-muted mb-3"><small>{{ $cls->department->name ?? '-' }} · {{ $cls->students->count() }} siswa</small></p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('teacher.attendance', $cls) }}" class="btn btn-sm btn-outline-portal"><i class="fas fa-clipboard-check me-1"></i>Absensi</a>
                <a href="{{ route('teacher.grades', $cls) }}" class="btn btn-sm btn-outline-portal"><i class="fas fa-chart-bar me-1"></i>Input Nilai</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
