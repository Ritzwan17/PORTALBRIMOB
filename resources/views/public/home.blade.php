<!DOCTYPE html>
<html class="light" lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>SMKN 2 Jakarta - Portal Utama</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    "primary": "#0ea5e9",
                    "background-light": "#f8f6f6",
                    "background-dark": "#221610",
                },
                fontFamily: {
                    "display": ["Lexend", "Public Sans", "sans-serif"]
                },
                borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
            },
        },
    }
</script>
<style>
    .glass-panel {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }
    .dark .glass-panel {
        background: rgba(34, 22, 16, 0.6);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .sidebar-glass {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(16px);
    }
    .dark .sidebar-glass {
        background: rgba(34, 22, 16, 0.85);
    }
</style>
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen">
<!-- Background Image Layer -->
<div class="fixed inset-0 z-0">
    <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-slate-900/40 z-10"></div>
    <img class="w-full h-full object-cover grayscale-[20%]" data-alt="Modern architecture of Gambir area in Jakarta" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDEAK5VLb7ecenzKsNRPAiFpPy-ujQiIaol1RB1AMLp4cDYuGf6b515tinqWtu924mzDgjWJJLWVDADdC3IzxEACmuR7UNMleFEJjV0Y4rkHOxORzzKscDQ7z1c5shzhnx_-BVFXPVptYfD-GaI_MymJrIgWcYbXkI-l69-hGGVHoDzl0gVpwRo-1B6kfpIOcfK4esbntOSbhCmhq9dIsiIa5nwD8sgjcOlz-o8G6AaLMqqO3dFEKQrPxhPhNNr5c57NuCOhhNdh2vu"/>
</div>

<div class="relative z-20 flex min-h-screen">
    <!-- Sidebar Navigation -->
    <aside class="w-72 sidebar-glass border-r border-slate-200/30 dark:border-slate-700/30 flex flex-col sticky top-0 h-screen hidden md:flex">
        <div class="p-8 flex flex-col h-full">
            <!-- Logo Section -->
            <div class="flex items-center gap-3 mb-10">
                <div class="size-12 rounded-xl bg-primary flex items-center justify-center text-white shadow-lg shadow-primary/30">
                    <span class="material-symbols-outlined text-3xl">school</span>
                </div>
                <div class="flex flex-col">
                    <h1 class="text-lg font-bold leading-tight tracking-tight">SMKN 2<br/>Jakarta</h1>
                    <p class="text-xs text-primary font-medium uppercase tracking-widest">Excellence</p>
                </div>
            </div>

            <!-- Nav Items -->
            <nav class="flex-1 space-y-1">
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('home') ? 'bg-primary text-white shadow-md' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/50' }} transition-all" href="{{ route('home') }}">
                    <span class="material-symbols-outlined">home</span>
                    <span class="font-medium">Home</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('profile') ? 'bg-primary text-white shadow-md' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/50' }} transition-all" href="{{ route('profile') }}">
                    <span class="material-symbols-outlined">domain</span>
                    <span class="font-medium">Profil Sekolah</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('departments') ? 'bg-primary text-white shadow-md' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/50' }} transition-all" href="{{ route('departments') }}">
                    <span class="material-symbols-outlined">account_tree</span>
                    <span class="font-medium">Jurusan</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('articles') ? 'bg-primary text-white shadow-md' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/50' }} transition-all" href="{{ route('articles') }}">
                    <span class="material-symbols-outlined">news</span>
                    <span class="font-medium">Berita</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('ppdb') ? 'bg-primary text-white shadow-md' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/50' }} transition-all" href="{{ route('ppdb') }}">
                    <span class="material-symbols-outlined">person_add</span>
                    <span class="font-medium">PPDB</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('gallery') ? 'bg-primary text-white shadow-md' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/50' }} transition-all" href="{{ route('gallery') }}">
                    <span class="material-symbols-outlined">gallery_thumbnail</span>
                    <span class="font-medium">Galeri</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('contact') ? 'bg-primary text-white shadow-md' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/50' }} transition-all" href="{{ route('contact') }}">
                    <span class="material-symbols-outlined">contact_support</span>
                    <span class="font-medium">Kontak</span>
                </a>
            </nav>

            <!-- Sidebar Bottom Login -->
            <div class="mt-auto pt-6 border-t border-slate-200 dark:border-slate-800">
                @auth
                    <a href="{{ route(auth()->user()->getDashboardRoute()) }}" class="w-full flex items-center justify-center gap-2 bg-slate-900 dark:bg-slate-100 text-white dark:text-slate-900 rounded-xl py-3 font-bold hover:bg-slate-800 transition-colors">
                        <span class="material-symbols-outlined text-lg">dashboard</span>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="w-full flex items-center justify-center gap-2 bg-slate-900 dark:bg-slate-100 text-white dark:text-slate-900 rounded-xl py-3 font-bold hover:bg-slate-800 transition-colors">
                        <span class="material-symbols-outlined text-lg">login</span>
                        Login Portal
                    </a>
                @endauth
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-4 md:p-8 @container overflow-y-auto max-h-screen">
        <!-- Header / Search -->
        <header class="flex justify-between items-center mb-8 gap-4">
            <!-- Mobile Menu button (Dummy) -->
            <button class="md:hidden glass-panel p-2 rounded-xl text-slate-800 flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-primary">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <div class="glass-panel rounded-full px-4 md:px-6 py-2 flex items-center gap-3 w-full max-w-md ml-auto md:ml-0">
                <span class="material-symbols-outlined text-slate-400">search</span>
                <input class="bg-transparent border-none focus:ring-0 text-sm w-full placeholder:text-slate-400" placeholder="Cari informasi..." type="text"/>
            </div>
            
            <div class="flex items-center gap-4">
                <button class="glass-panel p-2 rounded-full text-slate-600 dark:text-slate-300 hidden sm:flex">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <div class="h-10 w-[1px] bg-slate-200/30 hidden sm:block"></div>
                <div class="text-right hidden sm:block mt-1">
                    <p class="text-xs font-semibold text-white/90">{{ now()->format('l, d M') }}</p>
                    <p class="text-[10px] text-white/70 uppercase tracking-tighter">Tahun Ajaran {{ date('Y') }}/{{ date('Y')+1 }}</p>
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="glass-panel rounded-3xl p-6 md:p-10 mb-8 overflow-hidden relative border-none">
            <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-primary/10 to-transparent"></div>
            <div class="relative z-10 max-w-2xl">
                <span class="inline-block px-4 py-1 rounded-full bg-primary/20 text-primary text-xs font-bold mb-4 uppercase tracking-widest">Portal Resmi</span>
                <h2 class="text-4xl md:text-5xl font-black text-slate-900 dark:text-white leading-[1.1] mb-6">
                    Membangun Masa Depan di Jantung Ibu Kota
                </h2>
                <p class="text-base md:text-lg text-slate-700 dark:text-slate-300 mb-8 leading-relaxed font-medium">
                    Wujudkan impian profesionalmu bersama SMKN 2 Jakarta. Kurikulum industri terpadu dengan fasilitas modern di lokasi strategis pusat kota.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('ppdb') }}" class="bg-primary hover:bg-primary/90 text-white px-6 md:px-8 py-3 md:py-4 rounded-xl font-bold shadow-lg shadow-primary/30 transition-all flex items-center gap-2">
                        Daftar PPDB <span class="material-symbols-outlined">arrow_forward</span>
                    </a>
                    <a href="{{ route('departments') }}" class="glass-panel hover:bg-white/40 px-6 md:px-8 py-3 md:py-4 rounded-xl font-bold text-slate-800 dark:text-white transition-all">
                        Eksplor Jurusan
                    </a>
                </div>
            </div>
        </section>

        <!-- Quick Access Grid -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="glass-panel p-6 rounded-2xl hover:translate-y-[-4px] transition-transform group">
                <div class="size-14 rounded-xl bg-blue-500/20 text-blue-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-3xl">assignment_ind</span>
                </div>
                <h3 class="text-xl font-bold mb-2 text-slate-800">PPDB {{ date('Y') }}</h3>
                <p class="text-slate-600 dark:text-slate-400 text-sm mb-4 leading-relaxed font-medium">Pendaftaran Siswa Baru gelombang pertama telah dibuka. Cek persyaratan dan alur pendaftaran.</p>
                <a class="text-primary font-bold text-sm flex items-center gap-1 hover:gap-2 transition-all" href="{{ route('ppdb') }}">
                    Informasi Lengkap <span class="material-symbols-outlined text-xs">arrow_forward</span>
                </a>
            </div>
            
            <div class="glass-panel p-6 rounded-2xl hover:translate-y-[-4px] transition-transform group">
                <div class="size-14 rounded-xl bg-emerald-500/20 text-emerald-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-3xl">domain</span>
                </div>
                <h3 class="text-xl font-bold mb-2 text-slate-800">Profil Sekolah</h3>
                <p class="text-slate-600 dark:text-slate-400 text-sm mb-4 leading-relaxed font-medium">SMKN 2 Jakarta adalah sekolah menengah kejuruan dengan tenaga pendidik profesional.</p>
                <a class="text-primary font-bold text-sm flex items-center gap-1 hover:gap-2 transition-all" href="{{ route('profile') }}">
                    Lihat Profil <span class="material-symbols-outlined text-xs">arrow_forward</span>
                </a>
            </div>

            <div class="glass-panel p-6 rounded-2xl hover:translate-y-[-4px] transition-transform group">
                <div class="size-14 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform bg-sky-500/20 text-sky-600">
                    <span class="material-symbols-outlined text-3xl">news</span>
                </div>
                <h3 class="text-xl font-bold mb-2 text-slate-800">Berita Terbaru</h3>
                <p class="text-slate-600 dark:text-slate-400 text-sm mb-4 leading-relaxed font-medium">Ikuti terus perkembangan, pengumuman, dan acara penting yang ada di sekolah.</p>
                <a class="text-primary font-bold text-sm flex items-center gap-1 hover:gap-2 transition-all" href="{{ route('articles') }}">
                    Semua Berita <span class="material-symbols-outlined text-xs">arrow_forward</span>
                </a>
            </div>
        </section>

        <!-- Bottom Content: News and Calendar -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Latest News -->
            <div class="lg:col-span-2 space-y-6">
                <div class="flex items-center justify-between bg-white/40 p-3 rounded-2xl backdrop-blur-md">
                    <h2 class="text-xl font-bold flex items-center gap-2 text-slate-800 px-2">
                        <span class="material-symbols-outlined text-primary">feed</span>
                        Berita & Pengumuman
                    </h2>
                    <a href="{{ route('articles') }}" class="text-sm font-semibold text-primary hover:underline px-2 bg-white/50 py-1.5 rounded-lg">Lihat Semua</a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($articles ?? [] as $article)
                    <article class="glass-panel overflow-hidden rounded-2xl flex flex-col group h-full bg-white/60">
                        <div class="h-48 overflow-hidden relative">
                            @if($article->image)
                                <img src="{{ Storage::url($article->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $article->title }}">
                            @else
                                <div class="w-full h-full bg-slate-200 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-4xl text-slate-400">image</span>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        </div>
                        <div class="p-6 flex-1 flex flex-col relative -mt-10 bg-white/80 backdrop-blur-sm rounded-t-2xl z-10 transition-all">
                            <span class="inline-block px-2 py-1 bg-primary/10 text-primary text-[10px] font-bold uppercase rounded-md mb-3 self-start">{{ $article->category }}</span>
                            <h4 class="font-bold text-lg mb-2 leading-tight text-slate-900 group-hover:text-primary transition-colors line-clamp-2">
                                <a href="{{ route('article.show', $article->slug) }}">
                                    {{ $article->title }}
                                </a>
                            </h4>
                            <p class="text-sm text-slate-600 line-clamp-2 mb-4">{{ Str::limit(strip_tags($article->content), 100) }}</p>
                            
                            <div class="mt-auto flex items-center justify-between text-[11px] text-slate-500 font-medium border-t border-slate-200/50 pt-3">
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">calendar_today</span> {{ $article->published_at ? $article->published_at->format('d M Y') : $article->created_at->format('d M Y') }}</span>
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">visibility</span> {{ $article->views ?? 0 }} views</span>
                            </div>
                        </div>
                    </article>
                    @empty
                    <!-- Placeholder Articles -->
                    <article class="glass-panel overflow-hidden rounded-2xl flex flex-col group bg-white/60">
                        <div class="h-48 overflow-hidden">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Students working in a modern laboratory" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBZ1K_biKKGyyLXj6xmJ2pV_uyrqSrxs9VwS7Ff5hH5E-ncIMVBHckeoWLOYZ7DW3hBra2keV0_c7pc1EJ_qn9pnsVZU-k2gzTM4s9JL1tQtVzzhE0KpyyLwb_fUfybTCAxfKUFXr4apijqd4PDEf1iC9P9jasYhfPA8AMoTKl8gpXdcBqNibLZvHgeIup61Z5Sabitxx6BoZIX1brmzTCCxGBarYDZChFZS4Bg18vgxk64dheqKriPXObBoBU_oTdpk5uFGKeTpTxE"/>
                        </div>
                        <div class="p-6 flex-1 flex flex-col">
                            <span class="text-[10px] font-bold text-primary uppercase mb-2">Akademik</span>
                            <h4 class="font-bold text-lg mb-2 leading-tight text-slate-800">Kerja Sama Industri dengan Perusahaan Teknologi Nasional</h4>
                            <p class="text-sm text-slate-600 line-clamp-2 mb-4">SMKN 2 Jakarta resmi menjalin kemitraan strategis guna memperluas jaringan magang...</p>
                            <div class="mt-auto flex items-center justify-between text-[11px] text-slate-500 font-medium">
                                <span>20 Oktober {{ date('Y') }}</span>
                                <span>5 menit baca</span>
                            </div>
                        </div>
                    </article>
                    <article class="glass-panel overflow-hidden rounded-2xl flex flex-col group bg-white/60">
                        <div class="h-48 overflow-hidden">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="School event group photo" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDL2YZmO8mzCxs_Dk9gZKBSiii-0YlU1dLQSoDSwoq0Hz6q0FcVzAqaDB8zu2wZwE0jo6T-LLMicZ31DEiFEqdv4EF0njIMkPwlucRXcCK8KiomOwFUrKZfYQydeRJMDxEDVJTDtMUsAUEnLWD_JKxJKhwNdHIzA9fq2htVKaJTVl3FlVRa4mEHwo2N6_q3HMnkSSpFxN6isMYIEYMUo4aIzda-hw4YAb7WWTZ9Ac_BEU05QlaMYh6dhZ61Q8zQ3VxuiG4vQUsh6MaR"/>
                        </div>
                        <div class="p-6 flex-1 flex flex-col">
                            <span class="text-[10px] font-bold text-primary uppercase mb-2">Prestasi</span>
                            <h4 class="font-bold text-lg mb-2 leading-tight text-slate-800">Siswa SMKN 2 Jakarta Meraih Juara Lomba Tingkat Nasional</h4>
                            <p class="text-sm text-slate-600 line-clamp-2 mb-4">Kebanggaan luar biasa diraih oleh Siswa kami dalam ajang bergengsi tingkat nasional...</p>
                            <div class="mt-auto flex items-center justify-between text-[11px] text-slate-500 font-medium">
                                <span>18 Oktober {{ date('Y') }}</span>
                                <span>3 menit baca</span>
                            </div>
                        </div>
                    </article>
                    @endforelse
                </div>
            </div>

            <!-- Calendar Section -->
            <div class="space-y-6">
                <div class="flex items-center bg-white/40 p-3 rounded-2xl backdrop-blur-md">
                    <h2 class="text-xl font-bold flex items-center gap-2 text-slate-800 px-2">
                        <span class="material-symbols-outlined text-primary">event</span>
                        Agenda Sekolah
                    </h2>
                </div>
                
                <div class="glass-panel rounded-2xl p-6 space-y-6 bg-white/60">
                    <div class="flex items-center gap-4">
                        <div class="flex flex-col items-center justify-center size-14 rounded-xl bg-primary/10 text-primary border border-primary/20 shrink-0">
                            <span class="text-lg font-bold">25</span>
                            <span class="text-[10px] uppercase font-bold">OKT</span>
                        </div>
                        <div>
                            <h5 class="font-bold text-sm leading-tight text-slate-800">Workshop Pengembangan Karir Siswa</h5>
                            <p class="text-xs text-slate-600 mt-1">08:00 - 12:00 @ Aula Utama</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="flex flex-col items-center justify-center size-14 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 shrink-0">
                            <span class="text-lg font-bold">28</span>
                            <span class="text-[10px] uppercase font-bold">OKT</span>
                        </div>
                        <div>
                            <h5 class="font-bold text-sm leading-tight text-slate-800">Upacara Peringatan Hari Pendidikan</h5>
                            <p class="text-xs text-slate-600 mt-1">07:00 - 08:30 @ Lapangan Tengah</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="flex flex-col items-center justify-center size-14 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 shrink-0">
                            <span class="text-lg font-bold">02</span>
                            <span class="text-[10px] uppercase font-bold">NOV</span>
                        </div>
                        <div>
                            <h5 class="font-bold text-sm leading-tight text-slate-800">Ujian Tengah Semester</h5>
                            <p class="text-xs text-slate-600 mt-1">Seluruh Kelas & Jurusan</p>
                        </div>
                    </div>
                    
                    <button class="w-full py-3 text-sm font-bold text-slate-700 bg-white shadow-sm border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">
                        Lihat Kalender Akademik
                    </button>
                </div>
            </div>
        </div>

        <!-- Footer Small -->
        <footer class="mt-16 pt-8 border-t border-slate-200/20 text-center">
            <p class="text-sm text-slate-800 font-medium">
                © {{ date('Y') }} SMKN 2 Jakarta. Jl. Batu No.3, Gambir.
            </p>
            <div class="flex justify-center gap-6 mt-4">
                <a class="text-slate-600 hover:text-primary transition-colors bg-white/50 p-2 rounded-full backdrop-blur-sm" href="#"><span class="material-symbols-outlined">social_leaderboard</span></a>
                <a class="text-slate-600 hover:text-primary transition-colors bg-white/50 p-2 rounded-full backdrop-blur-sm" href="#"><span class="material-symbols-outlined">camera</span></a>
                <a class="text-slate-600 hover:text-primary transition-colors bg-white/50 p-2 rounded-full backdrop-blur-sm" href="#"><span class="material-symbols-outlined">play_circle</span></a>
            </div>
        </footer>
    </main>
</div>

<!-- Mobile Drawer Implementation can be added here -->
</body>
</html>
