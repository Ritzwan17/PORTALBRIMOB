@extends('layouts.dashboard')
@section('title', 'Konseling')
@section('page-title', 'Bimbingan Konseling')
@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="widget-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-history me-2 text-primary"></i>Riwayat Konseling</h6>
            @forelse($records as $r)
            <div class="p-3 rounded border mb-2">
                <div class="d-flex justify-content-between">
                    <div><div class="fw-semibold">{{ ucfirst($r->type) }}</div><small class="text-muted">{{ $r->date->format('d M Y') }} · {{ $r->counselor->name ?? '-' }}</small></div>
                    <span class="badge bg-{{ $r->status === 'completed' ? 'success' : ($r->status === 'scheduled' ? 'info' : 'warning') }}">{{ ucfirst($r->status) }}</span>
                </div>
                @if($r->notes)<p class="mt-2 mb-0 text-muted" style="font-size:0.85rem;">{{ $r->notes }}</p>@endif
            </div>
            @empty
            <p class="text-muted text-center py-3">Belum ada riwayat konseling.</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-4">
        <div class="widget-card p-4">
            <h6 class="fw-bold mb-3"><i class="fas fa-plus me-2 text-success"></i>Ajukan Konseling</h6>
            <form method="POST" action="{{ route('student.counseling.store') }}">
                @csrf
                <div class="mb-3"><label class="form-label">Jenis</label><select name="type" class="form-select"><option value="pribadi">Pribadi</option><option value="sosial">Sosial</option><option value="belajar">Belajar</option><option value="karir">Karir</option></select></div>
                <div class="mb-3"><label class="form-label">Tanggal</label><input type="date" name="date" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Catatan</label><textarea name="notes" class="form-control" rows="3" placeholder="Jelaskan permasalahan..."></textarea></div>
                <button type="submit" class="btn-primary-portal w-100"><i class="fas fa-send me-2"></i>Ajukan</button>
            </form>
        </div>
    </div>
</div>
@endsection
