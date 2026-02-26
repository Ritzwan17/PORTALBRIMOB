@extends('layouts.dashboard')
@section('title', 'Prestasi Anak')
@section('page-title', 'Prestasi & Pelanggaran - ' . $child->name)
@section('content')
<div class="mb-3"><a href="{{ route('parent.dashboard') }}" class="btn btn-sm btn-outline-portal"><i class="fas fa-arrow-left me-1"></i>Kembali</a></div>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="widget-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-trophy me-2 text-warning"></i>Prestasi</h6>
            @forelse($achievements as $a)
            <div class="p-3 border-bottom">
                <div class="fw-semibold">{{ $a->title }}</div>
                <small class="text-muted">{{ ucfirst($a->level) }} · {{ $a->date->format('d M Y') }}</small>
                @if($a->description)<p class="text-muted mt-1 mb-0" style="font-size:0.85rem;">{{ $a->description }}</p>@endif
            </div>
            @empty
            <p class="text-muted text-center py-3">Belum ada prestasi.</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-6">
        <div class="widget-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-exclamation-triangle me-2 text-danger"></i>Pelanggaran</h6>
            @forelse($violations as $v)
            <div class="p-3 border-bottom">
                <div class="fw-semibold">{{ $v->title }}</div>
                <small class="text-muted">{{ ucfirst($v->severity) }} · {{ $v->date->format('d M Y') }} · Poin: {{ $v->points }}</small>
                @if($v->description)<p class="text-muted mt-1 mb-0" style="font-size:0.85rem;">{{ $v->description }}</p>@endif
            </div>
            @empty
            <p class="text-muted text-center py-3">Tidak ada pelanggaran. 👍</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
