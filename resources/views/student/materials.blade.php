@extends('layouts.dashboard')
@section('title', 'Materi')
@section('page-title', 'Materi Pembelajaran')
@section('content')
<div class="row g-3">
    @forelse($materials as $m)
    <div class="col-md-6">
        <div class="widget-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="fw-bold mb-1">{{ $m->title }}</h6>
                    <small class="text-muted"><i class="fas fa-book me-1"></i>{{ $m->subject->name }} · <i class="fas fa-user me-1"></i>{{ $m->teacher->name }} · <i class="far fa-calendar me-1"></i>{{ $m->created_at->format('d M Y') }}</small>
                    <p class="mt-2 mb-0 text-muted" style="font-size:0.85rem;">{{ Str::limit($m->description, 100) }}</p>
                </div>
                @if($m->file_path)
                <a href="{{ asset('storage/'.$m->file_path) }}" class="btn btn-sm btn-outline-portal" download><i class="fas fa-download"></i></a>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5"><i class="fas fa-file-alt fs-1 text-muted mb-3"></i><p class="text-muted">Belum ada materi.</p></div>
    @endforelse
</div>
@endsection
