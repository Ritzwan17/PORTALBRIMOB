@extends('layouts.dashboard')
@section('title', 'Jadwal Pelajaran')
@section('page-title', 'Jadwal Pelajaran')
@section('content')
@php $days = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu']; @endphp
<div class="row g-4">
    @foreach($days as $day)
    <div class="col-lg-4 col-md-6">
        <div class="widget-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-calendar-day me-2 text-primary"></i>{{ $day }}</h6>
            @forelse($schedules->where('day', $day)->sortBy('start_time') as $s)
            <div class="schedule-card">
                <div class="time">{{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }}</div>
                <div class="subject">{{ $s->subject->name }}</div>
                <div class="teacher"><i class="fas fa-user me-1"></i>{{ $s->teacher->name }} · <i class="fas fa-door-open me-1"></i>{{ $s->room }}</div>
            </div>
            @empty
            <p class="text-muted text-center py-3"><small>Tidak ada jadwal</small></p>
            @endforelse
        </div>
    </div>
    @endforeach
</div>
@endsection
