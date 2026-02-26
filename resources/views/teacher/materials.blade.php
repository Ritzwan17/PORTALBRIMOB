@extends('layouts.dashboard')
@section('title', 'Materi')
@section('page-title', 'Kelola Materi')
@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="widget-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-file-alt me-2 text-primary"></i>Materi yang Diupload</h6>
            @forelse($materials as $m)
            <div class="p-3 rounded border mb-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="fw-semibold">{{ $m->title }}</div><small class="text-muted">{{ $m->subject->name }} · {{ $m->created_at->format('d M Y') }}</small></div>
                    @if($m->file_path)<a href="{{ asset('storage/'.$m->file_path) }}" class="btn btn-sm btn-outline-primary" download><i class="fas fa-download"></i></a>@endif
                </div>
            </div>
            @empty
            <p class="text-muted text-center py-3">Belum ada materi.</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-4">
        <div class="widget-card p-4">
            <h6 class="fw-bold mb-3"><i class="fas fa-upload me-2 text-success"></i>Upload Materi</h6>
            <form method="POST" action="{{ route('teacher.materials.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3"><label class="form-label">Judul</label><input type="text" name="title" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Mata Pelajaran</label><select name="subject_id" class="form-select">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label">Kelas</label><select name="classroom_id" class="form-select">@foreach($classrooms as $cls)<option value="{{ $cls->id }}">{{ $cls->name }}</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                <div class="mb-3"><label class="form-label">File</label><input type="file" name="file" class="form-control"></div>
                <button type="submit" class="btn-primary-portal w-100"><i class="fas fa-upload me-2"></i>Upload</button>
            </form>
        </div>
    </div>
</div>
@endsection
