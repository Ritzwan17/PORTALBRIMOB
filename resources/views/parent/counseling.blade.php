@extends('layouts.dashboard')
@section('title', 'Konseling Anak')
@section('page-title', 'Konseling - ' . $child->name)
@section('content')
<div class="mb-3"><a href="{{ route('parent.dashboard') }}" class="btn btn-sm btn-outline-portal"><i class="fas fa-arrow-left me-1"></i>Kembali</a></div>
@forelse($records as $r)
<div class="widget-card mb-3">
    <div class="d-flex justify-content-between align-items-center">
        <div><div class="fw-semibold">{{ ucfirst($r->type) }}</div><small class="text-muted">{{ $r->date->format('d M Y') }} · {{ $r->counselor->name ?? '-' }}</small></div>
        <span class="badge bg-{{ $r->status === 'completed' ? 'success' : 'info' }}">{{ ucfirst($r->status) }}</span>
    </div>
    @if($r->notes)<p class="mt-2 mb-0 text-muted" style="font-size:0.85rem;">{{ $r->notes }}</p>@endif
</div>
@empty
<div class="text-center py-5"><p class="text-muted">Belum ada riwayat konseling.</p></div>
@endforelse
@endsection
