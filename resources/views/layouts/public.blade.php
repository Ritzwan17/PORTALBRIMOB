<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal Web SMKN 2 Jakarta - Sekolah Menengah Kejuruan Negeri Unggulan">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal SMKN 2 Jakarta')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="{{ asset('css/portal.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-portal" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <div class="brand-icon">S2</div>
                <span>SMKN 2 Jakarta</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">Profil</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('departments*') ? 'active' : '' }}" href="{{ route('departments') }}">Jurusan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('ppdb') ? 'active' : '' }}" href="{{ route('ppdb') }}">PPDB</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('articles*') ? 'active' : '' }}" href="{{ route('articles') }}">Berita</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a></li>
                    <li class="nav-item ms-2">
                        @auth
                            <a class="btn btn-login-nav" href="{{ route(auth()->user()->getDashboardRoute()) }}">
                                <i class="fas fa-th-large me-1"></i> Dashboard
                            </a>
                        @else
                            <a class="btn btn-login-nav" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i> Login
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5><i class="fas fa-graduation-cap me-2"></i>SMKN 2 Jakarta</h5>
                    <p class="mb-3" style="font-size:0.9rem;">Mencetak generasi unggul, terampil, dan berkarakter yang siap menghadapi tantangan dunia kerja di era industri 4.0.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white fs-5"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-6">
                    <h5>Navigasi</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home') }}">Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('profile') }}">Profil</a></li>
                        <li class="mb-2"><a href="{{ route('departments') }}">Jurusan</a></li>
                        <li class="mb-2"><a href="{{ route('ppdb') }}">PPDB</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-6">
                    <h5>Informasi</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('articles') }}">Berita</a></li>
                        <li class="mb-2"><a href="{{ route('gallery') }}">Galeri</a></li>
                        <li class="mb-2"><a href="{{ route('contact') }}">Kontak</a></li>
                        <li class="mb-2"><a href="{{ route('login') }}">Login</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Hubungi Kami</h5>
                    <ul class="list-unstyled" style="font-size:0.9rem;">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2 text-primary"></i>Jl. Batu Ampar III No.3, Jakarta Timur</li>
                        <li class="mb-2"><i class="fas fa-phone me-2 text-primary"></i>(021) 8093052</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2 text-primary"></i>info@smkn2jkt.sch.id</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom text-center">
                <p class="mb-0">&copy; {{ date('Y') }} SMKN 2 Jakarta. All rights reserved. | Developed with <i class="fas fa-heart text-danger"></i></p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            document.getElementById('mainNavbar')?.classList.toggle('scrolled', window.scrollY > 50);
        });
    </script>
    @stack('scripts')
</body>
</html>
