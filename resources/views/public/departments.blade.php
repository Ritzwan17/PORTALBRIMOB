<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Jurusan - SMKN 2 Jakarta</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#137fec",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                    },
                    fontFamily: {
                        "display": ["Lexend", "sans-serif"]
                    },
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Lexend', sans-serif;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .glass-sidebar {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.4);
        }
        .dark .glass-card {
            background: rgba(16, 25, 34, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }
        .dark .glass-sidebar {
            background: rgba(16, 25, 34, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }
        .bg-immersive {
            background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDccBN5mi3PnnCv5qdrvsFv5JOBD8Zhyu1xtjIdl5vwDA0X8sRBDlNxs1RvRBpcZk5qg55x_QOZve7qlVgwFN4jMH1wW-VlYk3aTdJz3RBIUOH7cdf3dLrXCwcE4btozvS4hy_tIFi9l2bkuzBnd_HNsG9l1AgA5M2EUrWI_vbxnTfsG0SqfyhKOCF5z-az37DH1t2wwUECOjM3GFse5wnTh7VprdFl0L1ZXfxHUrG-xZcyQ9r1ayo9JHrJ57-Ljp6NdHYM2qlsRjSb');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
    </style>
</head>
<body class="bg-immersive text-slate-900 dark:text-slate-100 min-h-screen flex overflow-hidden">
    <div class="fixed inset-0 bg-slate-100/20 dark:bg-slate-900/50 pointer-events-none z-0"></div>
    
    <!-- Sidebar - Identical to Admin Immersive Dashboard -->
    <aside class="w-64 glass-sidebar flex-shrink-0 hidden lg:flex flex-col h-screen overflow-y-auto relative z-10 shadow-2xl">
        <div class="p-6 flex items-center gap-3">
            <div class="h-10 w-10 rounded-full bg-primary/20 flex items-center justify-center bg-cover bg-center ring-2 ring-white/50 shadow-md">
                <span class="material-symbols-outlined text-primary">school</span>
            </div>
            <div>
                <h1 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">Portal Publik</h1>
                <p class="text-xs text-slate-600 dark:text-slate-300">SMKN 2 Jakarta</p>
            </div>
        </div>

        <nav class="flex-1 px-4 space-y-6">
            <div>
                <h3 class="px-2 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-3">Navigasi Utama</h3>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('home') ? 'bg-primary/90 text-white shadow-md backdrop-blur-sm border border-primary/20' : 'text-slate-800 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-700/50 transition-colors' }}">
                            <span class="material-symbols-outlined text-[20px]">home</span>
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('profile*') ? 'bg-primary/90 text-white shadow-md backdrop-blur-sm border border-primary/20' : 'text-slate-800 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-700/50 transition-colors' }}">
                            <span class="material-symbols-outlined text-[20px]">account_balance</span>
                            Profil Sekolah
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('departments') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('departments*') ? 'bg-primary/90 text-white shadow-md backdrop-blur-sm border border-primary/20' : 'text-slate-800 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-700/50 transition-colors' }}">
                            <span class="material-symbols-outlined text-[20px]">school</span>
                            Jurusan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('articles') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('articles*') ? 'bg-primary/90 text-white shadow-md backdrop-blur-sm border border-primary/20' : 'text-slate-800 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-700/50 transition-colors' }}">
                            <span class="material-symbols-outlined text-[20px]">newspaper</span>
                            Berita & Artikel
                        </a>
                    </li>
                </ul>
            </div>
            <div>
                <h3 class="px-2 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-3">Informasi Lain</h3>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('ppdb') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('ppdb*') ? 'bg-primary/90 text-white shadow-md backdrop-blur-sm border border-primary/20' : 'text-slate-800 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-700/50 transition-colors' }}">
                            <span class="material-symbols-outlined text-[20px]">how_to_reg</span>
                            PPDB Online
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('gallery') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('gallery*') ? 'bg-primary/90 text-white shadow-md backdrop-blur-sm border border-primary/20' : 'text-slate-800 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-700/50 transition-colors' }}">
                            <span class="material-symbols-outlined text-[20px]">collections</span>
                            Galeri
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('contact*') ? 'bg-primary/90 text-white shadow-md backdrop-blur-sm border border-primary/20' : 'text-slate-800 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-700/50 transition-colors' }}">
                            <span class="material-symbols-outlined text-[20px]">contact_support</span>
                            Kontak Kami
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="p-4 border-t border-slate-200/50 dark:border-slate-700/50 bg-white/10 dark:bg-slate-800/20">
            @auth
                <div class="flex items-center gap-3 mb-3 px-2">
                    <div class="h-8 w-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm overflow-hidden">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ Str::limit(auth()->user()->name ?? 'User', 15) }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Logged in</p>
                    </div>
                </div>
                <a href="{{ route(auth()->user()->getDashboardRoute()) }}" class="flex items-center justify-center gap-2 px-3 py-2 w-full text-sm font-medium text-white bg-primary hover:bg-blue-600 rounded-lg transition-colors">
                    <span class="material-symbols-outlined text-[20px]">dashboard</span>
                    Ke Dashboard
                </a>
            @else
                 <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 px-3 py-2 w-full text-sm font-medium text-white bg-primary hover:bg-blue-600 rounded-lg transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[20px]">login</span>
                    Login Portal
                </a>
            @endauth
        </div>
    </aside>

    <main class="flex-1 overflow-x-hidden overflow-y-auto relative z-10 w-full h-full">
        <!-- Mobile Header -->
        <div class="lg:hidden flex items-center justify-between p-4 glass-sidebar border-b border-slate-200/50 dark:border-slate-800 sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-full bg-primary/20 flex items-center justify-center ring-2 ring-white/50">
                     <span class="material-symbols-outlined text-sm text-primary">school</span>
                </div>
                <span class="font-bold text-slate-900 dark:text-white">Portal Publik</span>
            </div>
            <button class="text-slate-600 hover:text-slate-800 dark:text-slate-300">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Top Dashboard-style Banner -->
            <div class="mb-8 rounded-2xl overflow-hidden shadow-2xl relative min-h-[140px] flex flex-col justify-end group border border-white/20">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-900/90 to-slate-900/60 backdrop-blur-[1px]"></div>
                <div class="relative p-6 sm:p-8 flex justify-between items-end">
                    <div>
                        <div class="flex items-center gap-2 mb-2 text-blue-300 font-medium text-sm">
                            <span class="material-symbols-outlined text-[18px]">school</span>
                            <span class="uppercase tracking-widest text-xs">Unggul & Berkarakter</span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-bold text-white mb-1 drop-shadow-md">Program Keahlian</h1>
                        <p class="text-slate-200 text-base drop-shadow-sm max-w-2xl">
                            Pilih Masa Depanmu di SMKN 2 Jakarta. Kami menyediakan program keahlian unggulan yang dirancang untuk tantangan industri masa kini.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Stats/Highlights Grid - like Dashboard widgets -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                <div class="glass-card p-5 rounded-xl transition-all hover:-translate-y-1">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-2 bg-blue-500/10 rounded-lg text-blue-600 dark:text-blue-400">
                            <span class="material-symbols-outlined">auto_stories</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-300 font-medium">Total Jurusan</p>
                        <h3 class="text-2xl font-bold text-slate-800 dark:text-white mt-1">{{ $departments->count() }} Pilihan</h3>
                        <p class="text-xs text-slate-500 mt-1">Terakreditasi A</p>
                    </div>
                </div>
                <div class="glass-card p-5 rounded-xl transition-all hover:-translate-y-1">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-2 bg-purple-500/10 rounded-lg text-purple-600 dark:text-purple-400">
                            <span class="material-symbols-outlined">handshake</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-300 font-medium">Mitra Industri</p>
                        <h3 class="text-2xl font-bold text-slate-800 dark:text-white mt-1">150+</h3>
                        <p class="text-xs text-slate-500 mt-1">Perusahaan Skala Nasional</p>
                    </div>
                </div>
                <div class="glass-card p-5 rounded-xl transition-all hover:-translate-y-1 hidden lg:block">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-2 bg-emerald-500/10 rounded-lg text-emerald-600 dark:text-emerald-400">
                            <span class="material-symbols-outlined">stars</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-300 font-medium">Lulusan Bekerja</p>
                        <h3 class="text-2xl font-bold text-slate-800 dark:text-white mt-1">85%</h3>
                        <p class="text-xs text-slate-500 mt-1">Terserap lulus sebelum 6 bulan</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Daftar Jurusan Tersedia</h2>
                <div class="relative w-48 sm:w-64">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                    <input class="w-full text-sm bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm border border-slate-200 dark:border-slate-700 rounded-lg py-2 pl-10 pr-4 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-primary shadow-sm" placeholder="Search departments..." type="text"/>
                </div>
            </div>

            <!-- Content Grid styling mirroring Dashboard stats/projects -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                @php 
                    $deptIcons = [
                        'RPL' => ['icon' => 'code', 'color' => 'blue'],
                        'DKV' => ['icon' => 'palette', 'color' => 'purple'],
                        'AKL' => ['icon' => 'payments', 'color' => 'emerald'],
                        'MP' => ['icon' => 'corporate_fare', 'color' => 'amber'],
                        'BR' => ['icon' => 'storefront', 'color' => 'rose']
                    ];
                    $defaultColor = 'blue';
                @endphp

                @forelse($departments as $dept)
                    @php 
                        $matchedIcons = collect($deptIcons)->first(function($val, $key) use ($dept) {
                            return str_contains(strtoupper($dept->name), $key) || strtoupper($dept->code) == $key;
                        });
                        $icon = $matchedIcons ? $matchedIcons['icon'] : 'school';
                        $color = $matchedIcons ? $matchedIcons['color'] : $defaultColor;
                        $desc = $dept->description ?? 'Program keahlian unggulan yang mempersiapkan siswa untuk berkarir di industri nyata dengan kurikulum modern.';
                    @endphp
                    
                    <a href="{{ route('department.show', $dept->id) }}" class="group flex flex-col p-6 glass-card rounded-xl hover:bg-white/90 dark:hover:bg-slate-800/90 transition-all cursor-pointer relative overflow-hidden h-full">
                        <!-- Decorative bg -->
                        <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-{{ $color }}-500/5 dark:bg-{{ $color }}-500/10 group-hover:scale-150 transition-transform duration-500 ease-in-out"></div>
                        
                        <div class="flex items-start gap-4 mb-4 relative z-10">
                            <div class="w-12 h-12 rounded-xl bg-{{ $color }}-100 dark:bg-{{ $color }}-900/50 flex items-center justify-center text-{{ $color }}-600 dark:text-{{ $color }}-300 flex-shrink-0 group-hover:-translate-y-1 transition-transform">
                                <span class="material-symbols-outlined">{{ $icon }}</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $dept->name }}</h3>
                                @if($dept->code)
                                    <span class="text-xs font-semibold text-{{ $color }}-700 bg-{{ $color }}-100/80 dark:bg-{{ $color }}-900/40 dark:text-{{ $color }}-300 px-2 py-0.5 rounded-full border border-{{ $color }}-200 dark:border-{{ $color }}-800 mt-1 inline-block">{{ $dept->code }}</span>
                                @endif
                            </div>
                        </div>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-6 flex-grow relative z-10">
                            {{ Str::limit($desc, 110) }}
                        </p>
                        
                        <div class="flex items-center justify-between mt-auto pt-4 border-t border-slate-200/50 dark:border-slate-700/50 relative z-10">
                            <span class="text-xs font-medium text-slate-500">Lihat Silabus & Detail</span>
                            <span class="material-symbols-outlined text-sm text-primary group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full glass-card rounded-xl p-10 flex flex-col items-center justify-center text-center">
                        <div class="w-16 h-16 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400 mb-4">
                            <span class="material-symbols-outlined text-3xl">inbox</span>
                        </div>
                        <h3 class="font-bold text-slate-700 dark:text-slate-300">Belum Ada Data Jurusan</h3>
                        <p class="text-sm text-slate-500 mt-1">Jurusan yang ditambahkan melalui admin panel akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

            <!-- "Siap Bergabung" CTA Box mirroring the System Alert box style from Dashboard -->
            <div class="glass-card rounded-xl shadow-lg overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-4 text-white flex justify-between items-center">
                    <h3 class="font-bold text-sm">Informasi Pendaftaran</h3>
                    <span class="material-symbols-outlined text-sm bg-white/20 p-1 rounded-full">campaign</span>
                </div>
                <div class="p-6">
                    <div class="flex flex-col sm:flex-row gap-5 items-center sm:items-start p-5 bg-blue-50/50 dark:bg-blue-900/10 rounded-xl border border-blue-100 dark:border-blue-800/30 text-center sm:text-left">
                        <div class="w-16 h-16 rounded-full bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center text-blue-600 dark:text-blue-400 flex-shrink-0">
                            <span class="material-symbols-outlined text-3xl">rocket_launch</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200">Siap Bergabung dengan Kami?</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed mt-2 mb-4">
                                Pendaftaran Peserta Didik Baru Gelombang 1 telah dibuka! Segera daftarkan dirimu dan pastikan kamu memilih masa depan yang tepat bersama SMKN 2 Jakarta.
                            </p>
                            <a href="{{ route('ppdb') }}" class="inline-flex items-center gap-2 py-2 px-6 text-sm font-medium text-white bg-primary border-transparent rounded-lg hover:bg-blue-600 transition-colors shadow-sm">
                                <span>Daftar Sekarang</span>
                                <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <footer class="mt-8 border-t border-slate-200/40 dark:border-slate-700/40 pt-6 text-center text-sm text-slate-800 dark:text-slate-400 pb-8 backdrop-blur-sm rounded-t-xl bg-white/20 dark:bg-slate-900/40 mx-4 lg:mx-0">
                <p class="font-medium drop-shadow-md">© {{ date('Y') }} SMKN 2 Jakarta - Portal Publik</p>
                <div class="flex justify-center gap-4 mt-2 font-medium text-xs">
                    <a class="hover:text-primary text-slate-600 dark:text-slate-200 transition-colors" href="#">Instagram</a>
                    <a class="hover:text-primary text-slate-600 dark:text-slate-200 transition-colors" href="#">Facebook</a>
                    <a class="hover:text-primary text-slate-600 dark:text-slate-200 transition-colors" href="#">Email</a>
                </div>
            </footer>
        </div>
    </main>
</body>
</html>
