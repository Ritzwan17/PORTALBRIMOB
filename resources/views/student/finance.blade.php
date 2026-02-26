@extends('layouts.dashboard')
@section('title', 'Keuangan')
@section('page-title', 'Keuangan & Tagihan')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4"><div class="widget-card text-center p-3"><div class="widget-value text-danger">{{ $invoices->where('status','unpaid')->count() }}</div><div class="widget-label">Belum Bayar</div></div></div>
    <div class="col-md-4"><div class="widget-card text-center p-3"><div class="widget-value text-warning">{{ $invoices->where('status','partial')->count() }}</div><div class="widget-label">Sebagian</div></div></div>
    <div class="col-md-4"><div class="widget-card text-center p-3"><div class="widget-value text-success">{{ $invoices->where('status','paid')->count() }}</div><div class="widget-label">Lunas</div></div></div>
</div>
@foreach($invoices as $inv)
<div class="widget-card mb-3">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0">{{ $inv->feeType->name ?? 'Tagihan' }}</h6>
            <small class="text-muted">{{ $inv->description ?? 'Bulan '.$inv->month.'/'.$inv->year }} · Jatuh tempo: {{ $inv->due_date?->format('d M Y') }}</small>
        </div>
        <div class="text-end">
            <div class="fw-bold fs-5">Rp {{ number_format($inv->amount,0,',','.') }}</div>
            <span class="badge-status badge-{{ $inv->status === 'paid' ? 'paid' : ($inv->status === 'partial' ? 'pending' : 'unpaid') }}">{{ ucfirst($inv->status) }}</span>
        </div>
    </div>
    @if($inv->status !== 'paid')
    <hr>
    <form method="POST" action="{{ route('student.finance.pay', $inv) }}" enctype="multipart/form-data" class="mt-2">
        @csrf
        <div class="row g-2 align-items-end">
            <div class="col-md-4"><label class="form-label">Jumlah Bayar</label><input type="number" name="amount" class="form-control" value="{{ $inv->amount }}" required></div>
            <div class="col-md-3"><label class="form-label">Metode</label><select name="method" class="form-select"><option value="transfer">Transfer Bank</option><option value="qris">QRIS</option><option value="cash">Tunai</option></select></div>
            <div class="col-md-3"><label class="form-label">Bukti Bayar</label><input type="file" name="proof" class="form-control" accept="image/*"></div>
            <div class="col-md-2"><button type="submit" class="btn-primary-portal w-100"><i class="fas fa-upload me-1"></i>Bayar</button></div>
        </div>
    </form>
    @endif
</div>
@endforeach
@endsection
