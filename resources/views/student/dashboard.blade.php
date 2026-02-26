@extends('layouts.dashboard')
@section('title', 'Dashboard Siswa')
@section('page-title', 'Dashboard Siswa')
@section('content')

{{-- Welcome Card --}}
<div class="widget-card mb-4" style="background:var(--gradient-primary);color:white;">
    <div class="d-flex align-items-center gap-3">
        <div class="user-avatar" style="width:56px;height:56px;font-size:1.2rem;background:rgba(255,255,255,0.2);">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
        <div>
            <h5 class="fw-bold mb-0">Selamat Datang, {{ $user->name }}! 👋</h5>
            <div style="opacity:0.85;">
                {{ $classStudent?->classroom?->name ?? 'Belum terdaftar di kelas' }}
                @if($classStudent?->classroom?->department) · {{ $classStudent->classroom->department->name }} @endif
            </div>
        </div>
    </div>
</div>

{{-- Stats Row --}}
<div class="row g-4 mb-4">
    <div class="col-md-3 col-6">
        <div class="widget-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="widget-label">Rata-rata Nilai</div>
                    <div class="widget-value">{{ $gradeAvg }}</div>
                </div>
                <div class="widget-icon" style="background:var(--gradient-primary)"><i class="fas fa-chart-line"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="widget-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="widget-label">Kehadiran</div>
                    <div class="widget-value">{{ $attendanceSummary['hadir'] }}</div>
                </div>
                <div class="widget-icon" style="background:linear-gradient(135deg,#10b981,#059669)"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="widget-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="widget-label">Alpa</div>
                    <div class="widget-value text-danger">{{ $attendanceSummary['alpa'] }}</div>
                </div>
                <div class="widget-icon" style="background:linear-gradient(135deg,#ef4444,#dc2626)"><i class="fas fa-times-circle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="widget-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="widget-label">Tagihan Pending</div>
                    <div class="widget-value">{{ $unpaidInvoices }}</div>
                </div>
                <div class="widget-icon" style="background:var(--gradient-accent)"><i class="fas fa-wallet"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Today's Schedule --}}
    <div class="col-lg-6">
        <div class="widget-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-clock me-2 text-primary"></i>Jadwal Hari Ini</h6>
            @forelse($todaySchedules as $s)
            <div class="schedule-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="time">{{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }}</div>
                        <div class="subject">{{ $s->subject->name }}</div>
                        <div class="teacher"><i class="fas fa-user me-1"></i>{{ $s->teacher->name }}</div>
                    </div>
                    <div class="text-end">
                        <small class="text-muted">{{ $s->room }}</small>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center text-muted py-4"><i class="fas fa-calendar-check fs-3 mb-2"></i><br>Tidak ada jadwal hari ini</div>
            @endforelse
            <a href="{{ route('student.schedule') }}" class="btn btn-sm btn-outline-portal mt-3">Lihat Semua Jadwal</a>
        </div>
    </div>

    {{-- Active Assignments --}}
    <div class="col-lg-6">
        <div class="widget-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-tasks me-2 text-warning"></i>Tugas Aktif</h6>
            @forelse($activeAssignments as $a)
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <div>
                    <div class="fw-semibold" style="font-size:0.9rem;">{{ $a->title }}</div>
                    <small class="text-muted">{{ $a->subject->name }}</small>
                </div>
                <div class="text-end">
                    <small class="{{ $a->due_date->lt(now()->addDays(2)) ? 'text-danger fw-bold' : 'text-muted' }}">
                        <i class="far fa-clock me-1"></i>{{ $a->due_date->format('d M, H:i') }}
                    </small>
                </div>
            </div>
            @empty
            <div class="text-center text-muted py-4"><i class="fas fa-clipboard-check fs-3 mb-2"></i><br>Tidak ada tugas aktif</div>
            @endforelse
            <a href="{{ route('student.assignments') }}" class="btn btn-sm btn-outline-portal mt-3">Lihat Semua Tugas</a>
        </div>
    </div>
</div>

{{-- Quick Links --}}
<div class="row g-3 mt-3">
    <div class="col-md-2 col-4"><a href="{{ route('student.grades') }}" class="widget-card d-block text-center text-decoration-none p-3"><i class="fas fa-chart-bar text-primary fs-4 mb-2"></i><div class="fw-semibold" style="font-size:0.8rem;">Nilai</div></a></div>
    <div class="col-md-2 col-4"><a href="{{ route('student.attendance') }}" class="widget-card d-block text-center text-decoration-none p-3"><i class="fas fa-clipboard-check text-success fs-4 mb-2"></i><div class="fw-semibold" style="font-size:0.8rem;">Absensi</div></a></div>
    <div class="col-md-2 col-4"><a href="{{ route('student.materials') }}" class="widget-card d-block text-center text-decoration-none p-3"><i class="fas fa-file-alt text-info fs-4 mb-2"></i><div class="fw-semibold" style="font-size:0.8rem;">Materi</div></a></div>
    <div class="col-md-2 col-4"><a href="{{ route('student.finance') }}" class="widget-card d-block text-center text-decoration-none p-3"><i class="fas fa-wallet text-warning fs-4 mb-2"></i><div class="fw-semibold" style="font-size:0.8rem;">Keuangan</div></a></div>
    <div class="col-md-2 col-4"><a href="{{ route('student.extracurriculars') }}" class="widget-card d-block text-center text-decoration-none p-3"><i class="fas fa-futbol text-danger fs-4 mb-2"></i><div class="fw-semibold" style="font-size:0.8rem;">Ekskul</div></a></div>
    <div class="col-md-2 col-4"><a href="{{ route('student.counseling') }}" class="widget-card d-block text-center text-decoration-none p-3"><i class="fas fa-comment-dots text-secondary fs-4 mb-2"></i><div class="fw-semibold" style="font-size:0.8rem;">Konseling</div></a></div>
</div>
@endsection
