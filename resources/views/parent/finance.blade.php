@extends('layouts.dashboard')
@section('title', 'Keuangan Anak')
@section('page-title', 'Keuangan - ' . $child->name)
@section('content')
<div class="mb-3"><a href="{{ route('parent.dashboard') }}" class="btn btn-sm btn-outline-portal"><i class="fas fa-arrow-left me-1"></i>Kembali</a></div>
@foreach($invoices as $inv)
<div class="widget-card mb-3">
    <div class="d-flex justify-content-between align-items-center">
        <div><h6 class="fw-bold mb-0">{{ $inv->feeType->name ?? 'Tagihan' }}</h6><small class="text-muted">Jatuh tempo: {{ $inv->due_date?->format('d M Y') }}</small></div>
        <div class="text-end"><div class="fw-bold fs-5">Rp {{ number_format($inv->amount,0,',','.') }}</div><span class="badge-status badge-{{ $inv->status === 'paid' ? 'paid' : 'unpaid' }}">{{ ucfirst($inv->status) }}</span></div>
    </div>
</div>
@endforeach
@endsection
