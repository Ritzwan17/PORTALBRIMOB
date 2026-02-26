<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Portal Dashboard') - SMK Gambir Madani</title>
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
    @stack('styles')
</head>
<body class="bg-immersive text-slate-900 dark:text-slate-100 min-h-screen flex overflow-hidden">
    <div class="fixed inset-0 bg-slate-100/20 dark:bg-slate-900/50 pointer-events-none z-0"></div>
    
    <aside class="w-64 glass-sidebar flex-shrink-0 hidden lg:flex flex-col h-screen overflow-y-auto relative z-10 shadow-2xl">
        <div class="p-6 flex items-center gap-3">
            <div class="h-10 w-10 rounded-full bg-primary/20 flex items-center justify-center bg-cover bg-center ring-2 ring-white/50 shadow-md" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCvg5PS4p9ob0DkihHcbqcKew89toQFaBO8mbbFP95-UZ81vY22F7w6rcyqsy-kB7jd6CBMZsT6rmMWcYhQTh12N7AkaEmgyR4TtjyH_6rElHiSqRuMoScyWJg4xBxOamr9x5S9RFNCmOfxF-1Z_yWc-mHo0PSWw7U75vrf0KZONZjKFxgUzdOkcUQ0N7QSDWOrYyA1dXVbIu2vUihn-aqAf6PV-pLxTxQ0LUpKzN37MRvi00TnD0_fjep7DqJsnZnIH4ekvJ-lOXDg');"></div>
            <div>
                <h1 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">Admin Portal</h1>
                <p class="text-xs text-slate-600 dark:text-slate-300">SMKN 2 Jakarta</p>
            </div>
        </div>

        <nav class="flex-1 px-4 space-y-6">
            <div>
                <h3 class="px-2 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-3">Main Menu</h3>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-primary/90 text-white shadow-md backdrop-blur-sm border border-primary/20' : 'text-slate-800 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-700/50 transition-colors' }}">
                            <span class="material-symbols-outlined text-[20px]">dashboard</span>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.users*') ? 'bg-primary/90 text-white shadow-md backdrop-blur-sm border border-primary/20' : 'text-slate-800 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-700/50 transition-colors' }}">
                            <span class="material-symbols-outlined text-[20px]">manage_accounts</span>
                            User Management
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.finance') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.finance*') ? 'bg-primary/90 text-white shadow-md backdrop-blur-sm border border-primary/20' : 'text-slate-800 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-700/50 transition-colors' }}">
                            <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
                            Keuangan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.articles') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.articles*') ? 'bg-primary/90 text-white shadow-md backdrop-blur-sm border border-primary/20' : 'text-slate-800 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-700/50 transition-colors' }}">
                            <span class="material-symbols-outlined text-[20px]">newspaper</span>
                            Berita & Artikel
                        </a>
                    </li>
                </ul>
            </div>
            <div>
                <h3 class="px-2 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-3">Akademik</h3>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('admin.academic-years') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.academic*') ? 'bg-primary/90 text-white shadow-md backdrop-blur-sm border border-primary/20' : 'text-slate-800 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-700/50 transition-colors' }}">
                            <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                            Tahun Ajaran
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.classrooms') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.classrooms*') ? 'bg-primary/90 text-white shadow-md backdrop-blur-sm border border-primary/20' : 'text-slate-800 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-700/50 transition-colors' }}">
                            <span class="material-symbols-outlined text-[20px]">school</span>
                            Kelola Kelas
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.subjects') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.subjects*') ? 'bg-primary/90 text-white shadow-md backdrop-blur-sm border border-primary/20' : 'text-slate-800 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-700/50 transition-colors' }}">
                            <span class="material-symbols-outlined text-[20px]">book</span>
                            Mata Pelajaran
                        </a>
                    </li>
                </ul>
            </div>
            <div>
                <h3 class="px-2 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-3">Sistem</h3>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.settings*') ? 'bg-primary/90 text-white shadow-md backdrop-blur-sm border border-primary/20' : 'text-slate-800 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-700/50 transition-colors' }}">
                            <span class="material-symbols-outlined text-[20px]">settings_applications</span>
                            Pengaturan
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="p-4 border-t border-slate-200/50 dark:border-slate-700/50 bg-white/10 dark:bg-slate-800/20">
            <div class="flex items-center gap-3 mb-3 px-2">
                <div class="h-8 w-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm overflow-hidden">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ auth()->user()->name ?? 'Administrator' }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">System Manager</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-3 py-2 w-full text-sm font-medium text-red-600 hover:bg-red-50/50 dark:text-red-400 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-x-hidden overflow-y-auto relative z-10 w-full h-full">
        <!-- Mobile Header -->
        <div class="lg:hidden flex items-center justify-between p-4 glass-sidebar border-b border-slate-200/50 dark:border-slate-800 sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-full bg-primary/10 bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBmVUu__GpqWZIla-xq-CgbR9IZ5cE562cMRnke_lQd5ZstuKKw82DVVrcZxDF-YRe-3T2ZrfQBaNjFsvO8Rz54crSDWYR9ftY6_zMOCgsTfyAsYz29nvQUGLpliE6AFC_8tficKpdsGKFydW-aEKB20n02IqGsBFkc9EBe7n3xRoNK0gG0OylPPoa48OEkq8TWW7875ff5QGEXdWleuAxwmvyGHWsc_UXUwnd9PZeoYD0PH9FC6vm4BoHDvz86ST-858r68lCh_ALg');"></div>
                <span class="font-bold text-slate-900 dark:text-white">Admin Panel</span>
            </div>
            <button class="text-slate-600 hover:text-slate-800 dark:text-slate-300">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
            
            <footer class="mt-8 border-t border-slate-200/40 dark:border-slate-700/40 pt-6 text-center text-sm text-slate-800 dark:text-slate-400 pb-8 backdrop-blur-sm rounded-t-xl bg-white/20 dark:bg-slate-900/40 mx-4 lg:mx-0">
                <p class="font-medium drop-shadow-md">© {{ date('Y') }} SMKN 2 Jakarta - Administrator Portal</p>
                <div class="flex justify-center gap-4 mt-2 font-medium text-xs">
                    <a class="hover:text-primary text-slate-600 dark:text-slate-200 transition-colors" href="#">System Status: Online</a>
                </div>
            </footer>
        </div>
    </main>

    @stack('scripts')
</body>
</html>
