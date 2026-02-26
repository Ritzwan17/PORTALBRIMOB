@extends('layouts.dashboard')
@section('title', 'Dashboard Guru')
@section('page-title', 'Dashboard Guru')
@section('content')

<div class="widget-card mb-4" style="background:linear-gradient(135deg,#10b981,#059669);color:white;">
    <div class="d-flex align-items-center gap-3">
        <div class="user-avatar" style="width:56px;height:56px;font-size:1.2rem;background:rgba(255,255,255,0.2);">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
        <div>
            <h5 class="fw-bold mb-0">Selamat Datang, {{ $user->name }}! 👋</h5>
            <div style="opacity:0.85;">{{ $myClasses->count() }} mata pelajaran · {{ $totalStudents }} siswa</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4 col-6">
        <div class="widget-card">
            <div class="d-flex justify-content-between align-items-start">
                <div><div class="widget-label">Kelas Diampu</div><div class="widget-value">{{ $myClasses->pluck('classroom_id')->unique()->count() }}</div></div>
                <div class="widget-icon" style="background:var(--gradient-primary)"><i class="fas fa-chalkboard"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="widget-card">
            <div class="d-flex justify-content-between align-items-start">
                <div><div class="widget-label">Total Siswa</div><div class="widget-value">{{ $totalStudents }}</div></div>
                <div class="widget-icon" style="background:linear-gradient(135deg,#10b981,#059669)"><i class="fas fa-user-graduate"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-12">
        <div class="widget-card">
            <div class="d-flex justify-content-between align-items-start">
                <div><div class="widget-label">Jadwal Hari Ini</div><div class="widget-value">{{ $todaySchedules->count() }} sesi</div></div>
                <div class="widget-icon" style="background:var(--gradient-accent)"><i class="fas fa-calendar-day"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="widget-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-clock me-2 text-primary"></i>Jadwal Mengajar Hari Ini</h6>
            @forelse($todaySchedules as $s)
            <div class="schedule-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="time">{{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }}</div>
                        <div class="subject">{{ $s->subject->name }}</div>
                        <div class="teacher"><i class="fas fa-door-open me-1"></i>{{ $s->classroom->name }}</div>
                    </div>
                    <div class="text-end"><small class="text-muted">{{ $s->room }}</small></div>
                </div>
            </div>
            @empty
            <div class="text-center text-muted py-4"><i class="fas fa-coffee fs-3 mb-2"></i><br>Tidak ada jadwal hari ini</div>
            @endforelse
            <a href="{{ route('teacher.schedule') }}" class="btn btn-sm btn-outline-portal mt-3">Lihat Semua Jadwal</a>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="widget-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-chalkboard me-2 text-success"></i>Kelas yang Diampu</h6>
            @foreach($myClasses->groupBy('classroom_id') as $cid => $classGroup)
            @php $cls = $classGroup->first(); @endphp
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <div>
                    <div class="fw-semibold" style="font-size:0.9rem;">{{ $cls->classroom->name }}</div>
                    <small class="text-muted">{{ $classGroup->pluck('subject.name')->join(', ') }}</small>
                </div>
                <a href="{{ route('teacher.attendance', $cls->classroom) }}" class="btn btn-sm btn-outline-portal">Absensi</a>
            </div>
            @endforeach
            <a href="{{ route('teacher.classrooms') }}" class="btn btn-sm btn-outline-portal mt-3">Kelola Kelas</a>
        </div>
    </div>
</div>

<div class="row g-3 mt-3">
    <div class="col-md-3 col-6"><a href="{{ route('teacher.materials') }}" class="widget-card d-block text-center text-decoration-none p-3"><i class="fas fa-file-upload text-primary fs-4 mb-2"></i><div class="fw-semibold" style="font-size:0.85rem;">Upload Materi</div></a></div>
    <div class="col-md-3 col-6"><a href="{{ route('teacher.assignments') }}" class="widget-card d-block text-center text-decoration-none p-3"><i class="fas fa-tasks text-warning fs-4 mb-2"></i><div class="fw-semibold" style="font-size:0.85rem;">Buat Tugas</div></a></div>
    <div class="col-md-3 col-6"><a href="{{ route('teacher.classrooms') }}" class="widget-card d-block text-center text-decoration-none p-3"><i class="fas fa-clipboard-list text-success fs-4 mb-2"></i><div class="fw-semibold" style="font-size:0.85rem;">Input Nilai</div></a></div>
    <div class="col-md-3 col-6"><a href="{{ route('teacher.schedule') }}" class="widget-card d-block text-center text-decoration-none p-3"><i class="fas fa-calendar-alt text-info fs-4 mb-2"></i><div class="fw-semibold" style="font-size:0.85rem;">Jadwal Lengkap</div></a></div>
</div>
@endsection
