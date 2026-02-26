@extends('layouts.dashboard')
@section('title', 'Nilai Anak')
@section('page-title', 'Nilai - ' . $child->name)
@section('content')
<div class="mb-3"><a href="{{ route('parent.dashboard') }}" class="btn btn-sm btn-outline-portal"><i class="fas fa-arrow-left me-1"></i>Kembali</a></div>
<div class="table-portal">
    <table class="table table-hover mb-0">
        <thead><tr><th>Mata Pelajaran</th><th class="text-center">Tugas</th><th class="text-center">UTS</th><th class="text-center">UAS</th><th class="text-center">Akhir</th><th class="text-center">Predikat</th></tr></thead>
        <tbody>
            @forelse($grades as $g)
            <tr>
                <td class="fw-semibold">{{ $g->subject->name }}</td>
                <td class="text-center">{{ $g->assignment_grade ?? '-' }}</td>
                <td class="text-center">{{ $g->mid_exam_grade ?? '-' }}</td>
                <td class="text-center">{{ $g->final_exam_grade ?? '-' }}</td>
                <td class="text-center fw-bold {{ ($g->final_grade ?? 0) >= 75 ? 'text-success' : 'text-danger' }}">{{ $g->final_grade ?? '-' }}</td>
                <td class="text-center">@php $fg = $g->final_grade ?? 0; @endphp<span class="badge bg-{{ $fg >= 90 ? 'success' : ($fg >= 80 ? 'primary' : ($fg >= 70 ? 'warning' : 'danger')) }}">{{ $fg >= 90 ? 'A' : ($fg >= 80 ? 'B' : ($fg >= 70 ? 'C' : 'D')) }}</span></td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada nilai.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
