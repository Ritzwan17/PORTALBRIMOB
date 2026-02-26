@extends('layouts.dashboard')
@section('title', 'Dashboard Orang Tua')
@section('page-title', 'Dashboard Orang Tua')
@section('content')

<div class="widget-card mb-4" style="background:linear-gradient(135deg,#8b5cf6,#6366f1);color:white;">
    <div class="d-flex align-items-center gap-3">
        <div class="user-avatar" style="width:56px;height:56px;font-size:1.2rem;background:rgba(255,255,255,0.2);">{{ strtoupper(substr($parent->name, 0, 2)) }}</div>
        <div>
            <h5 class="fw-bold mb-0">Selamat Datang, {{ $parent->name }}! 👋</h5>
            <div style="opacity:0.85;">Monitoring {{ count($childrenData) }} anak</div>
        </div>
    </div>
</div>

@foreach($childrenData as $data)
<div class="widget-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0"><i class="fas fa-user-graduate me-2 text-primary"></i>{{ $data['child']->name }}</h6>
        <span class="badge bg-primary">{{ $data['classStudent']?->classroom?->name ?? 'Belum terdaftar' }}</span>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-6">
            <div class="p-3 rounded" style="background:var(--gray-100);">
                <div class="text-muted" style="font-size:0.8rem;">Rata-rata Nilai</div>
                <div class="fw-bold fs-4">{{ $data['gradeAvg'] }}</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="p-3 rounded" style="background:#d1fae5;">
                <div class="text-muted" style="font-size:0.8rem;">Kehadiran</div>
                <div class="fw-bold fs-4 text-success">{{ $data['hadirCount'] }}/{{ $data['totalAttendance'] }}</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="p-3 rounded" style="background:{{ $data['unpaidInvoices'] > 0 ? '#fee2e2' : '#d1fae5' }};">
                <div class="text-muted" style="font-size:0.8rem;">Tagihan Belum Bayar</div>
                <div class="fw-bold fs-4 {{ $data['unpaidInvoices'] > 0 ? 'text-danger' : 'text-success' }}">{{ $data['unpaidInvoices'] }}</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="p-3 rounded" style="background:var(--gray-100);">
                <div class="text-muted" style="font-size:0.8rem;">Jurusan</div>
                <div class="fw-bold" style="font-size:0.95rem;">{{ $data['classStudent']?->classroom?->department?->code ?? '-' }}</div>
            </div>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('parent.grades', $data['child']->id) }}" class="btn btn-sm btn-outline-portal"><i class="fas fa-chart-bar me-1"></i>Nilai</a>
        <a href="{{ route('parent.attendance', $data['child']->id) }}" class="btn btn-sm btn-outline-portal"><i class="fas fa-clipboard-check me-1"></i>Absensi</a>
        <a href="{{ route('parent.schedule', $data['child']->id) }}" class="btn btn-sm btn-outline-portal"><i class="fas fa-clock me-1"></i>Jadwal</a>
        <a href="{{ route('parent.finance', $data['child']->id) }}" class="btn btn-sm btn-outline-portal"><i class="fas fa-wallet me-1"></i>Keuangan</a>
        <a href="{{ route('parent.counseling', $data['child']->id) }}" class="btn btn-sm btn-outline-portal"><i class="fas fa-comment-dots me-1"></i>Konseling</a>
        <a href="{{ route('parent.achievements', $data['child']->id) }}" class="btn btn-sm btn-outline-portal"><i class="fas fa-trophy me-1"></i>Prestasi</a>
    </div>
</div>
@endforeach
@endsection
