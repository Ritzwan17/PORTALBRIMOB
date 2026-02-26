@extends('layouts.dashboard')
@section('title', 'Review Pengumpulan')
@section('page-title', 'Review: ' . $assignment->title)
@section('content')
<div class="widget-card mb-4">
    <h6 class="fw-bold"><i class="fas fa-info-circle me-2 text-primary"></i>{{ $assignment->title }}</h6>
    <small class="text-muted">{{ $assignment->subject->name }} · Deadline: {{ $assignment->due_date->format('d M Y H:i') }}</small>
    @if($assignment->description)<p class="mt-2 mb-0">{{ $assignment->description }}</p>@endif
</div>

<div class="table-portal">
    <table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Siswa</th><th>File</th><th>Waktu</th><th>Status</th><th>Nilai</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($submissions as $i => $sub)
            <tr>
                <td>{{ $i+1 }}</td>
                <td class="fw-semibold">{{ $sub->student->name ?? '-' }}</td>
                <td>@if($sub->file_path)<a href="{{ asset('storage/'.$sub->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-download me-1"></i>File</a>@else - @endif</td>
                <td><small>{{ $sub->created_at->format('d M Y H:i') }}</small><br>@if($sub->created_at->gt($assignment->due_date))<span class="badge bg-danger">Terlambat</span>@else<span class="badge bg-success">Tepat Waktu</span>@endif</td>
                <td><span class="badge bg-{{ $sub->grade ? 'success' : 'warning' }}">{{ $sub->grade ? 'Dinilai' : 'Belum Dinilai' }}</span></td>
                <td>{{ $sub->grade ?? '-' }}</td>
                <td>
                    @if(!$sub->grade)
                    <form action="{{ route('teacher.submissions.grade', $sub) }}" method="POST" class="d-flex gap-1">
                        @csrf
                        <input type="number" name="grade" class="form-control form-control-sm" min="0" max="100" style="width:70px;" required>
                        <button class="btn btn-sm btn-success"><i class="fas fa-check"></i></button>
                    </form>
                    @else
                    <span class="text-success"><i class="fas fa-check-circle"></i></span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pengumpulan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3"><a href="{{ route('teacher.assignments') }}" class="btn-outline-portal"><i class="fas fa-arrow-left me-2"></i>Kembali</a></div>
@endsection
