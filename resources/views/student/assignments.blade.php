@extends('layouts.dashboard')
@section('title', 'Tugas')
@section('page-title', 'Tugas & Pengumpulan')
@section('content')
@foreach($assignments as $a)
<div class="widget-card mb-3">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h6 class="fw-bold mb-1">{{ $a->title }}</h6>
            <small class="text-muted"><i class="fas fa-book me-1"></i>{{ $a->subject->name }} · <i class="far fa-clock me-1"></i>Deadline: {{ $a->due_date->format('d M Y, H:i') }}</small>
            <p class="mt-2 mb-0" style="font-size:0.9rem;">{{ Str::limit($a->description, 200) }}</p>
        </div>
        <div class="text-end">
            @php $submitted = $a->submissions->where('user_id', auth()->id())->first(); @endphp
            @if($submitted)
                <span class="badge bg-success"><i class="fas fa-check me-1"></i>Dikumpulkan</span>
                @if($submitted->grade) <div class="mt-1"><span class="badge bg-primary">Nilai: {{ $submitted->grade }}</span></div> @endif
            @elseif($a->due_date->lt(now()))
                <span class="badge bg-danger">Terlambat</span>
            @else
                <span class="badge bg-warning">Belum dikumpulkan</span>
            @endif
        </div>
    </div>
    @if(!$submitted && $a->due_date->gt(now()))
    <hr>
    <form method="POST" action="{{ route('student.assignments.submit', $a) }}" enctype="multipart/form-data" class="mt-2">
        @csrf
        <div class="row g-2 align-items-end">
            <div class="col-md-6"><label class="form-label">Upload File</label><input type="file" name="file" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Catatan</label><input type="text" name="notes" class="form-control" placeholder="Opsional"></div>
            <div class="col-md-2"><button type="submit" class="btn-primary-portal w-100"><i class="fas fa-upload me-1"></i>Kirim</button></div>
        </div>
    </form>
    @endif
</div>
@endforeach
@if($assignments->isEmpty())
<div class="text-center py-5"><i class="fas fa-clipboard-check fs-1 text-muted mb-3"></i><p class="text-muted">Tidak ada tugas saat ini.</p></div>
@endif
@endsection
