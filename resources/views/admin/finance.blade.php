@extends('layouts.dashboard')
@section('title', 'Keuangan')
@section('page-title', 'Manajemen Keuangan')
@section('content')

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="widget-card"><div class="d-flex justify-content-between align-items-start"><div><div class="widget-label">Total Tagihan</div><div class="widget-value">{{ $invoices->total() }}</div></div><div class="widget-icon" style="background:var(--gradient-primary)"><i class="fas fa-file-invoice"></i></div></div></div>
    </div>
    <div class="col-md-4">
        <div class="widget-card"><div class="d-flex justify-content-between align-items-start"><div><div class="widget-label">Pending Verifikasi</div><div class="widget-value text-warning">{{ $pendingPayments->count() }}</div></div><div class="widget-icon" style="background:var(--gradient-accent)"><i class="fas fa-clock"></i></div></div></div>
    </div>
    <div class="col-md-4">
        <div class="widget-card"><div class="d-flex justify-content-between align-items-start"><div><div class="widget-label">Lunas</div><div class="widget-value text-success">{{ $invoices->where('status', 'paid')->count() }}</div></div><div class="widget-icon" style="background:linear-gradient(135deg,#10b981,#059669)"><i class="fas fa-check-circle"></i></div></div></div>
    </div>
</div>

@if($pendingPayments->count())
<div class="widget-card mb-4">
    <h6 class="fw-bold mb-3"><i class="fas fa-clock me-2 text-warning"></i>Pembayaran Menunggu Verifikasi</h6>
    <div class="table-portal">
        <table class="table table-hover mb-0">
            <thead><tr><th>Siswa</th><th>Jenis</th><th>Jumlah</th><th>Bukti</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($pendingPayments as $p)
                <tr>
                    <td class="fw-semibold">{{ $p->invoice->user->name ?? '-' }}</td>
                    <td>{{ $p->invoice->feeType->name ?? '-' }}</td>
                    <td>Rp {{ number_format($p->amount,0,',','.') }}</td>
                    <td>@if($p->proof_file)<a href="{{ asset('storage/'.$p->proof_file) }}" target="_blank" class="btn btn-sm btn-outline-info"><i class="fas fa-eye"></i></a>@else - @endif</td>
                    <td><small>{{ $p->payment_date?->format('d M Y') }}</small></td>
                    <td>
                        <form action="{{ route('admin.payments.verify', $p) }}" method="POST" class="d-inline">@csrf <button class="btn btn-sm btn-success"><i class="fas fa-check"></i></button></form>
                        <form action="{{ route('admin.payments.reject', $p) }}" method="POST" class="d-inline">@csrf <button class="btn btn-sm btn-danger"><i class="fas fa-times"></i></button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="widget-card">
    <h6 class="fw-bold mb-3"><i class="fas fa-file-invoice me-2 text-primary"></i>Semua Tagihan</h6>
    <div class="table-portal">
        <table class="table table-hover mb-0">
            <thead><tr><th>Siswa</th><th>Jenis</th><th>Jumlah</th><th>Status</th><th>Jatuh Tempo</th></tr></thead>
            <tbody>
                @foreach($invoices as $inv)
                <tr>
                    <td class="fw-semibold">{{ $inv->user->name ?? '-' }}</td>
                    <td>{{ $inv->feeType->name ?? '-' }}</td>
                    <td>Rp {{ number_format($inv->amount,0,',','.') }}</td>
                    <td><span class="badge-status badge-{{ $inv->status === 'paid' ? 'paid' : ($inv->status === 'partial' ? 'pending' : 'unpaid') }}">{{ ucfirst($inv->status) }}</span></td>
                    <td><small>{{ $inv->due_date?->format('d M Y') }}</small></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $invoices->links() }}</div>
</div>
@endsection
