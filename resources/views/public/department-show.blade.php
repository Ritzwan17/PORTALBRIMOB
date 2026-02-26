@extends('layouts.public')
@section('title', $department->name . ' - SMKN 2 Jakarta')
@section('content')
<section style="padding-top:100px;" class="section">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('departments') }}">Jurusan</a></li><li class="breadcrumb-item active">{{ $department->code }}</li></ol>
        </nav>
        <div class="widget-card p-4">
            <h2 class="fw-bold mb-2">{{ $department->name }}</h2>
            <p class="text-primary fw-semibold mb-3">{{ $department->code }}</p>
            <p>{{ $department->description ?? 'Program keahlian unggulan yang mempersiapkan siswa untuk berkarir di bidang industri dengan kompetensi yang relevan dan up-to-date.' }}</p>
        </div>
        @if($department->classrooms->count())
        <h5 class="fw-bold mt-4 mb-3">Kelas Aktif</h5>
        <div class="row g-3">
            @foreach($department->classrooms as $cls)
            <div class="col-md-3 col-6">
                <div class="widget-card text-center p-3"><i class="fas fa-door-open text-primary fs-4 mb-2"></i><div class="fw-bold">{{ $cls->name }}</div><small class="text-muted">{{ $cls->grade }}</small></div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection
