@extends('layouts.dashboard')
@section('title', 'Ekskul')
@section('page-title', 'Ekstrakurikuler')
@section('content')
<div class="row g-4">
    @forelse($extracurriculars as $e)
    <div class="col-md-4 col-6">
        <div class="widget-card text-center p-4">
            <div class="widget-icon mx-auto mb-3" style="background:var(--gradient-primary)"><i class="fas fa-{{ $e->category === 'olahraga' ? 'futbol' : ($e->category === 'seni' ? 'palette' : 'code') }}"></i></div>
            <h6 class="fw-bold">{{ $e->name }}</h6>
            <small class="text-muted d-block mb-2">{{ ucfirst($e->category) }} · {{ $e->day }}, {{ $e->time }}</small>
            <p class="text-muted" style="font-size:0.85rem;">{{ Str::limit($e->description, 80) }}</p>
            <span class="badge bg-{{ $e->is_active ? 'success' : 'secondary' }}">{{ $e->is_active ? 'Aktif' : 'Nonaktif' }}</span>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5"><i class="fas fa-futbol fs-1 text-muted mb-3"></i><p class="text-muted">Belum ada ekskul tersedia.</p></div>
    @endforelse
</div>
@endsection
