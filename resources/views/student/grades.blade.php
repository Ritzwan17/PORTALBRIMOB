@extends('layouts.dashboard')
@section('title', 'Nilai')
@section('page-title', 'Nilai Akademik')
@section('content')
<div class="widget-card mb-4" style="background:var(--gradient-primary);color:white;">
    <div class="d-flex justify-content-between align-items-center">
        <div><h5 class="fw-bold mb-0">Rata-rata Keseluruhan</h5><small style="opacity:0.85;">Semester aktif</small></div>
        <div class="fs-1 fw-bold">{{ $grades->avg('final_grade') ? number_format($grades->avg('final_grade'), 1) : '-' }}</div>
    </div>
</div>
<div class="table-portal">
    <table class="table table-hover mb-0">
        <thead><tr><th>Mata Pelajaran</th><th class="text-center">Tugas</th><th class="text-center">UTS</th><th class="text-center">UAS</th><th class="text-center">Nilai Akhir</th><th class="text-center">Predikat</th></tr></thead>
        <tbody>
            @forelse($grades as $g)
            <tr>
                <td class="fw-semibold">{{ $g->subject->name }}</td>
                <td class="text-center">{{ $g->assignment_grade ?? '-' }}</td>
                <td class="text-center">{{ $g->mid_exam_grade ?? '-' }}</td>
                <td class="text-center">{{ $g->final_exam_grade ?? '-' }}</td>
                <td class="text-center fw-bold {{ ($g->final_grade ?? 0) >= ($g->subject->passing_grade ?? 75) ? 'text-success' : 'text-danger' }}">{{ $g->final_grade ?? '-' }}</td>
                <td class="text-center">
                    @php $fg = $g->final_grade; @endphp
                    <span class="badge bg-{{ $fg >= 90 ? 'success' : ($fg >= 80 ? 'primary' : ($fg >= 70 ? 'warning' : 'danger')) }}">{{ $fg >= 90 ? 'A' : ($fg >= 80 ? 'B' : ($fg >= 70 ? 'C' : 'D')) }}</span>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada nilai tersedia.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
