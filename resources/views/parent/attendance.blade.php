@extends('layouts.dashboard')
@section('title', 'Absensi Anak')
@section('page-title', 'Absensi - ' . $child->name)
@section('content')
<div class="mb-3"><a href="{{ route('parent.dashboard') }}" class="btn btn-sm btn-outline-portal"><i class="fas fa-arrow-left me-1"></i>Kembali</a></div>
<div class="row g-4 mb-4">
    <div class="col-md-3 col-6"><div class="widget-card text-center p-3"><div class="widget-value text-success">{{ $attendances->where('status','hadir')->count() }}</div><div class="widget-label">Hadir</div></div></div>
    <div class="col-md-3 col-6"><div class="widget-card text-center p-3"><div class="widget-value text-info">{{ $attendances->where('status','izin')->count() }}</div><div class="widget-label">Izin</div></div></div>
    <div class="col-md-3 col-6"><div class="widget-card text-center p-3"><div class="widget-value text-warning">{{ $attendances->where('status','sakit')->count() }}</div><div class="widget-label">Sakit</div></div></div>
    <div class="col-md-3 col-6"><div class="widget-card text-center p-3"><div class="widget-value text-danger">{{ $attendances->where('status','alpa')->count() }}</div><div class="widget-label">Alpa</div></div></div>
</div>
<div class="table-portal">
    <table class="table table-hover mb-0">
        <thead><tr><th>Tanggal</th><th>Mata Pelajaran</th><th>Status</th><th>Keterangan</th></tr></thead>
        <tbody>@foreach($attendances as $a)<tr><td>{{ $a->date->format('d M Y') }}</td><td>{{ $a->subject->name ?? '-' }}</td><td><span class="badge-status badge-{{ $a->status }}">{{ ucfirst($a->status) }}</span></td><td><small class="text-muted">{{ $a->notes ?? '-' }}</small></td></tr>@endforeach</tbody>
    </table>
</div>
@endsection
