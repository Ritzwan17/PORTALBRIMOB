<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Portal SMKN 2 Jakarta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="{{ asset('css/portal.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="dashboard-wrapper">
        {{-- SIDEBAR --}}
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <div class="brand-icon">S2</div>
                <span>SMKN 2 Jakarta</span>
            </div>
            <nav class="sidebar-menu">
                @if(auth()->user()->isAdmin())
                    <div class="menu-label">Dashboard</div>
                    <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-th-large"></i> Dashboard</a>
                    <div class="menu-label">Manajemen</div>
                    <a href="{{ route('admin.users') }}" class="menu-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}"><i class="fas fa-users"></i> Pengguna</a>
                    <a href="{{ route('admin.academic-years') }}" class="menu-item {{ request()->routeIs('admin.academic*') ? 'active' : '' }}"><i class="fas fa-calendar-alt"></i> Tahun Ajaran</a>
                    <a href="{{ route('admin.classrooms') }}" class="menu-item {{ request()->routeIs('admin.classrooms*') ? 'active' : '' }}"><i class="fas fa-school"></i> Kelas</a>
                    <a href="{{ route('admin.subjects') }}" class="menu-item {{ request()->routeIs('admin.subjects*') ? 'active' : '' }}"><i class="fas fa-book"></i> Mata Pelajaran</a>
                    <div class="menu-label">Konten</div>
                    <a href="{{ route('admin.articles') }}" class="menu-item {{ request()->routeIs('admin.articles*') ? 'active' : '' }}"><i class="fas fa-newspaper"></i> Berita</a>
                    <div class="menu-label">Keuangan</div>
                    <a href="{{ route('admin.finance') }}" class="menu-item {{ request()->routeIs('admin.finance*') ? 'active' : '' }}"><i class="fas fa-money-bill-wave"></i> Keuangan</a>
                    <div class="menu-label">Sistem</div>
                    <a href="{{ route('admin.settings') }}" class="menu-item {{ request()->routeIs('admin.settings*') ? 'active' : '' }}"><i class="fas fa-cog"></i> Pengaturan</a>
                @elseif(auth()->user()->isGuru())
                    <div class="menu-label">Dashboard</div>
                    <a href="{{ route('teacher.dashboard') }}" class="menu-item {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}"><i class="fas fa-th-large"></i> Dashboard</a>
                    <div class="menu-label">Mengajar</div>
                    <a href="{{ route('teacher.schedule') }}" class="menu-item {{ request()->routeIs('teacher.schedule') ? 'active' : '' }}"><i class="fas fa-clock"></i> Jadwal</a>
                    <a href="{{ route('teacher.classrooms') }}" class="menu-item {{ request()->routeIs('teacher.classrooms*') ? 'active' : '' }}"><i class="fas fa-chalkboard"></i> Kelas Saya</a>
                    <a href="{{ route('teacher.materials') }}" class="menu-item {{ request()->routeIs('teacher.materials*') ? 'active' : '' }}"><i class="fas fa-file-alt"></i> Materi</a>
                    <a href="{{ route('teacher.assignments') }}" class="menu-item {{ request()->routeIs('teacher.assignments*') ? 'active' : '' }}"><i class="fas fa-tasks"></i> Tugas</a>
                @elseif(auth()->user()->isSiswa())
                    <div class="menu-label">Dashboard</div>
                    <a href="{{ route('student.dashboard') }}" class="menu-item {{ request()->routeIs('student.dashboard') ? 'active' : '' }}"><i class="fas fa-th-large"></i> Dashboard</a>
                    <div class="menu-label">Akademik</div>
                    <a href="{{ route('student.schedule') }}" class="menu-item {{ request()->routeIs('student.schedule') ? 'active' : '' }}"><i class="fas fa-clock"></i> Jadwal</a>
                    <a href="{{ route('student.grades') }}" class="menu-item {{ request()->routeIs('student.grades') ? 'active' : '' }}"><i class="fas fa-chart-bar"></i> Nilai</a>
                    <a href="{{ route('student.attendance') }}" class="menu-item {{ request()->routeIs('student.attendance') ? 'active' : '' }}"><i class="fas fa-clipboard-check"></i> Absensi</a>
                    <a href="{{ route('student.materials') }}" class="menu-item {{ request()->routeIs('student.materials') ? 'active' : '' }}"><i class="fas fa-file-alt"></i> Materi</a>
                    <a href="{{ route('student.assignments') }}" class="menu-item {{ request()->routeIs('student.assignments') ? 'active' : '' }}"><i class="fas fa-tasks"></i> Tugas</a>
                    <div class="menu-label">Lainnya</div>
                    <a href="{{ route('student.finance') }}" class="menu-item {{ request()->routeIs('student.finance') ? 'active' : '' }}"><i class="fas fa-wallet"></i> Keuangan</a>
                    <a href="{{ route('student.extracurriculars') }}" class="menu-item {{ request()->routeIs('student.extracurriculars') ? 'active' : '' }}"><i class="fas fa-futbol"></i> Ekskul</a>
                    <a href="{{ route('student.counseling') }}" class="menu-item {{ request()->routeIs('student.counseling') ? 'active' : '' }}"><i class="fas fa-comment-dots"></i> Konseling</a>
                @elseif(auth()->user()->isOrangtua())
                    <div class="menu-label">Dashboard</div>
                    <a href="{{ route('parent.dashboard') }}" class="menu-item {{ request()->routeIs('parent.dashboard') ? 'active' : '' }}"><i class="fas fa-th-large"></i> Dashboard</a>
                @endif

                <div class="menu-label mt-3">Akun</div>
                <a href="{{ route('home') }}" class="menu-item"><i class="fas fa-globe"></i> Ke Website</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="menu-item w-100 border-0 text-start" style="background:none;cursor:pointer;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </nav>
        </aside>

        {{-- MAIN CONTENT --}}
        <div class="main-content">
            <header class="topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm d-lg-none" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                    <h4>@yield('page-title', 'Dashboard')</h4>
                </div>
                <div class="user-info">
                    <span class="d-none d-md-inline text-muted" style="font-size:0.85rem;">{{ auth()->user()->name }}</span>
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                </div>
            </header>
            <div class="content-area">
                @if(session('success'))
                    <div class="alert alert-success alert-portal alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-portal alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-portal alert-dismissible fade show" role="alert">
                        <ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('show');
        });
    </script>
    @stack('scripts')
</body>
</html>
