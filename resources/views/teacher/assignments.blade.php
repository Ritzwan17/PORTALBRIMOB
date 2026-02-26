@extends('layouts.dashboard')
@section('title', 'Tugas')
@section('page-title', 'Kelola Tugas')
@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="widget-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-tasks me-2 text-primary"></i>Daftar Tugas</h6>
            @forelse($assignments as $a)
            <div class="p-3 rounded border mb-2">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="fw-semibold">{{ $a->title }}</div>
                        <small class="text-muted">{{ $a->subject->name }} · {{ $a->classroom->name ?? 'Semua' }} · Deadline: {{ $a->due_date->format('d M Y H:i') }}</small>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('teacher.submissions.review', $a) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye me-1"></i>{{ $a->submissions->count() }} Kiriman</a>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-muted text-center py-3">Belum ada tugas.</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-4">
        <div class="widget-card p-4">
            <h6 class="fw-bold mb-3"><i class="fas fa-plus me-2 text-success"></i>Buat Tugas Baru</h6>
            <form method="POST" action="{{ route('teacher.assignments.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3"><label class="form-label">Judul</label><input type="text" name="title" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Mapel</label><select name="subject_id" class="form-select">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label">Kelas</label><select name="classroom_id" class="form-select">@foreach($classrooms as $cls)<option value="{{ $cls->id }}">{{ $cls->name }}</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3"></textarea></div>
                <div class="mb-3"><label class="form-label">Deadline</label><input type="datetime-local" name="due_date" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">File (opsional)</label><input type="file" name="file" class="form-control"></div>
                <button type="submit" class="btn-primary-portal w-100"><i class="fas fa-save me-2"></i>Buat Tugas</button>
            </form>
        </div>
    </div>
</div>
@endsection
