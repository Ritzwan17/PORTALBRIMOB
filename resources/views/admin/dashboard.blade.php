@extends('layouts.admin-immersive')
@section('title', 'Dashboard Overview')
@section('content')

<div class="mb-8 rounded-2xl overflow-hidden shadow-2xl relative min-h-[180px] flex flex-col justify-end group border border-white/20">
    <div class="absolute inset-0 bg-gradient-to-r from-blue-900/90 to-slate-900/60 backdrop-blur-[1px]"></div>
    <div class="relative p-6 sm:p-8 flex justify-between items-end">
        <div>
            <div class="flex items-center gap-2 mb-2 text-blue-300 font-medium text-sm">
                <span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
                <span>Administrator Access</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-1 drop-shadow-md">Dashboard Overview</h1>
            <p class="text-slate-200 text-base drop-shadow-sm">Welcome back, {{ auth()->user()->name ?? 'Administrator' }}. System is running optimally.</p>
        </div>
        <div class="hidden sm:block text-right">
            <p class="text-white/80 text-sm font-medium">Last Login</p>
            <p class="text-white font-bold text-lg">Today, {{ date('h:i A') }}</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="glass-card p-5 rounded-xl transition-all hover:-translate-y-1">
        <div class="flex items-start justify-between mb-4">
            <div class="p-2 bg-blue-500/10 rounded-lg text-blue-600 dark:text-blue-400">
                <span class="material-symbols-outlined">groups</span>
            </div>
            <span class="text-xs font-semibold text-green-700 bg-green-100/80 dark:bg-green-900/40 dark:text-green-300 px-2 py-1 rounded-full border border-green-200 dark:border-green-800">Growth</span>
        </div>
        <div>
            <p class="text-sm text-slate-600 dark:text-slate-300 font-medium">Total Students</p>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-white mt-1">{{ number_format($stats['total_siswa'] ?? 0) }}</h3>
            <p class="text-xs text-slate-500 mt-1">Active Accounts</p>
        </div>
    </div>

    <div class="glass-card p-5 rounded-xl transition-all hover:-translate-y-1">
        <div class="flex items-start justify-between mb-4">
            <div class="p-2 bg-purple-500/10 rounded-lg text-purple-600 dark:text-purple-400">
                <span class="material-symbols-outlined">badge</span>
            </div>
            <span class="text-xs font-semibold text-slate-600 bg-slate-100/80 dark:bg-slate-700/50 dark:text-slate-300 px-2 py-1 rounded-full border border-slate-200 dark:border-slate-700">Active</span>
        </div>
        <div>
            <p class="text-sm text-slate-600 dark:text-slate-300 font-medium">Total Staff</p>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-white mt-1">{{ number_format($stats['total_guru'] ?? 0) }}</h3>
            <p class="text-xs text-slate-500 mt-1">Teachers & Admin</p>
        </div>
    </div>

    <div class="glass-card p-5 rounded-xl transition-all hover:-translate-y-1">
        <div class="flex items-start justify-between mb-4">
            <div class="p-2 bg-amber-500/10 rounded-lg text-amber-600 dark:text-amber-400">
                <span class="material-symbols-outlined">how_to_reg</span>
            </div>
            <span class="text-xs font-semibold text-amber-700 bg-amber-100/80 dark:bg-amber-900/40 dark:text-amber-300 px-2 py-1 rounded-full border border-amber-200 dark:border-amber-800">Pending</span>
        </div>
        <div>
            <p class="text-sm text-slate-600 dark:text-slate-300 font-medium">Pending Payments</p>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-white mt-1">{{ number_format($stats['pending_payments'] ?? 0) }}</h3>
            <p class="text-xs text-slate-500 mt-1">Require Verification</p>
        </div>
    </div>

    <div class="glass-card p-5 rounded-xl transition-all hover:-translate-y-1">
        <div class="flex items-start justify-between mb-4">
            <div class="p-2 bg-emerald-500/10 rounded-lg text-emerald-600 dark:text-emerald-400">
                <span class="material-symbols-outlined">account_balance_wallet</span>
            </div>
            <span class="text-xs font-semibold text-emerald-700 bg-emerald-100/80 dark:bg-emerald-900/40 dark:text-emerald-300 px-2 py-1 rounded-full border border-emerald-200 dark:border-emerald-800">+12%</span>
        </div>
        <div>
            <p class="text-sm text-slate-600 dark:text-slate-300 font-medium">Monthly Revenue</p>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-white mt-1">Rp {{ number_format($stats['total_revenue'] ?? 0, 0, ',', '.') }}</h3>
            <p class="text-xs text-slate-500 mt-1">SPP & Development Fees</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <div class="lg:col-span-2 space-y-6">
        <div class="glass-card p-6 rounded-xl shadow-lg">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Registration & Revenue Trends</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Comparative analysis for the current academic year</p>
                </div>
                <select class="text-sm border-slate-200 rounded-lg bg-white/50 backdrop-blur-sm focus:ring-primary focus:border-primary">
                    <option>Last 6 Months</option>
                    <option>Last Year</option>
                </select>
            </div>
            <div class="h-64 flex items-end justify-between gap-2 px-2">
                <div class="w-full flex flex-col gap-1 group cursor-pointer">
                    <div class="flex items-end justify-center gap-1 h-full">
                        <div class="w-3 bg-blue-300/60 dark:bg-blue-600/60 rounded-t-sm h-[40%] group-hover:bg-blue-400 transition-all"></div>
                        <div class="w-3 bg-emerald-400/80 dark:bg-emerald-500/80 rounded-t-sm h-[30%] group-hover:bg-emerald-500 transition-all"></div>
                    </div>
                    <p class="text-[10px] text-center text-slate-500">May</p>
                </div>
                <!-- Other static bar charts just visually replicated here -->
                <div class="w-full flex flex-col gap-1 group cursor-pointer">
                    <div class="flex items-end justify-center gap-1 h-full">
                        <div class="w-3 bg-blue-300/60 dark:bg-blue-600/60 rounded-t-sm h-[55%] group-hover:bg-blue-400 transition-all"></div>
                        <div class="w-3 bg-emerald-400/80 dark:bg-emerald-500/80 rounded-t-sm h-[45%] group-hover:bg-emerald-500 transition-all"></div>
                    </div>
                    <p class="text-[10px] text-center text-slate-500">Jun</p>
                </div>
                <div class="w-full flex flex-col gap-1 group cursor-pointer">
                    <div class="flex items-end justify-center gap-1 h-full">
                        <div class="w-3 bg-blue-300/60 dark:bg-blue-600/60 rounded-t-sm h-[75%] group-hover:bg-blue-400 transition-all"></div>
                        <div class="w-3 bg-emerald-400/80 dark:bg-emerald-500/80 rounded-t-sm h-[60%] group-hover:bg-emerald-500 transition-all"></div>
                    </div>
                    <p class="text-[10px] text-center text-slate-500">Jul</p>
                </div>
                <div class="w-full flex flex-col gap-1 group cursor-pointer">
                    <div class="flex items-end justify-center gap-1 h-full">
                        <div class="w-3 bg-blue-300/60 dark:bg-blue-600/60 rounded-t-sm h-[85%] group-hover:bg-blue-400 transition-all"></div>
                        <div class="w-3 bg-emerald-400/80 dark:bg-emerald-500/80 rounded-t-sm h-[65%] group-hover:bg-emerald-500 transition-all"></div>
                    </div>
                    <p class="text-[10px] text-center text-slate-500">Aug</p>
                </div>
                <div class="w-full flex flex-col gap-1 group cursor-pointer">
                    <div class="flex items-end justify-center gap-1 h-full">
                        <div class="w-3 bg-blue-300/60 dark:bg-blue-600/60 rounded-t-sm h-[50%] group-hover:bg-blue-400 transition-all"></div>
                        <div class="w-3 bg-emerald-400/80 dark:bg-emerald-500/80 rounded-t-sm h-[55%] group-hover:bg-emerald-500 transition-all"></div>
                    </div>
                    <p class="text-[10px] text-center text-slate-500">Sep</p>
                </div>
                <div class="w-full flex flex-col gap-1 group cursor-pointer">
                    <div class="flex items-end justify-center gap-1 h-full">
                        <div class="w-3 bg-blue-300/60 dark:bg-blue-600/60 rounded-t-sm h-[60%] group-hover:bg-blue-400 transition-all"></div>
                        <div class="w-3 bg-emerald-400/80 dark:bg-emerald-500/80 rounded-t-sm h-[70%] group-hover:bg-emerald-500 transition-all"></div>
                    </div>
                    <p class="text-[10px] text-center text-slate-500">Oct</p>
                </div>
            </div>
            <div class="flex justify-center gap-6 mt-4">
                <div class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-300">
                    <span class="w-3 h-3 rounded-full bg-blue-300/80 dark:bg-blue-600/80"></span>
                    Registrations
                </div>
                <div class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-300">
                    <span class="w-3 h-3 rounded-full bg-emerald-400/80 dark:bg-emerald-500/80"></span>
                    Collected Fees
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <a href="{{ route('admin.users') }}" class="group flex flex-col items-center justify-center p-4 glass-card rounded-xl hover:bg-white/90 dark:hover:bg-slate-800/90 transition-all cursor-pointer">
                <div class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center text-indigo-600 dark:text-indigo-300 mb-2 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined">person_add</span>
                </div>
                <span class="text-xs font-bold text-center text-slate-700 dark:text-slate-200">Kelola User</span>
            </a>
            <a href="{{ route('admin.classrooms') }}" class="group flex flex-col items-center justify-center p-4 glass-card rounded-xl hover:bg-white/90 dark:hover:bg-slate-800/90 transition-all cursor-pointer">
                <div class="w-10 h-10 rounded-full bg-cyan-100 dark:bg-cyan-900/50 flex items-center justify-center text-cyan-600 dark:text-cyan-300 mb-2 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined">school</span>
                </div>
                <span class="text-xs font-bold text-center text-slate-700 dark:text-slate-200">Kelola Kelas</span>
            </a>
            <a href="{{ route('admin.articles.create') }}" class="group flex flex-col items-center justify-center p-4 glass-card rounded-xl hover:bg-white/90 dark:hover:bg-slate-800/90 transition-all cursor-pointer">
                <div class="w-10 h-10 rounded-full bg-rose-100 dark:bg-rose-900/50 flex items-center justify-center text-rose-600 dark:text-rose-300 mb-2 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined">campaign</span>
                </div>
                <span class="text-xs font-bold text-center text-slate-700 dark:text-slate-200">Buat Berita</span>
            </a>
             <a href="{{ route('admin.finance') }}" class="group flex flex-col items-center justify-center p-4 glass-card rounded-xl hover:bg-white/90 dark:hover:bg-slate-800/90 transition-all cursor-pointer">
                <div class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-700/50 flex items-center justify-center text-slate-600 dark:text-slate-300 mb-2 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined">account_balance_wallet</span>
                </div>
                <span class="text-xs font-bold text-center text-slate-700 dark:text-slate-200">Keuangan</span>
            </a>
        </div>
    </div>

    <div class="lg:col-span-1 flex flex-col gap-6">
        <div class="glass-card rounded-xl shadow-lg p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-slate-900 dark:text-white">Recent Activities</h3>
                <a href="#" class="text-xs text-primary font-medium hover:underline">View Log</a>
            </div>
            
            <div class="space-y-0 relative">
                <div class="absolute left-[11px] top-3 bottom-3 w-[2px] bg-slate-200 dark:bg-slate-700/50"></div>
                
                @forelse(collect($recentLogs ?? [])->take(5) as $index => $log)
                    <div class="relative pl-8 pb-6 last:pb-0">
                        <div class="absolute left-0 top-1 w-6 h-6 rounded-full bg-white dark:bg-slate-800 border-2 {{ $index % 2 == 0 ? 'border-green-500' : 'border-blue-500' }} z-10 flex items-center justify-center">
                            <div class="w-2 h-2 {{ $index % 2 == 0 ? 'bg-green-500' : 'bg-blue-500' }} rounded-full"></div>
                        </div>
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $log->action }}</p>
                        <p class="text-xs text-slate-500 mb-1">By {{ $log->user?->name ?? 'System' }}</p>
                        <p class="text-[10px] text-slate-400">{{ $log->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <div class="relative pl-8 pb-6 text-sm text-slate-500 text-center py-4">No recent activities</div>
                @endforelse
            </div>
        </div>

        <div class="glass-card rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-red-600 to-red-700 p-4 text-white flex justify-between items-center">
                <h3 class="font-bold text-sm">System Alerts</h3>
                <span class="material-symbols-outlined text-sm bg-white/20 p-1 rounded-full">warning</span>
            </div>
            <div class="p-4 space-y-3">
                <div class="flex gap-3 items-start p-3 bg-red-50/50 dark:bg-red-900/10 rounded-lg border border-red-100 dark:border-red-800/30">
                    <span class="material-symbols-outlined text-red-500 text-lg mt-0.5">storage</span>
                    <div>
                        <p class="text-xs font-bold text-slate-800 dark:text-slate-200">Storage Warning</p>
                        <p class="text-[11px] text-slate-600 dark:text-slate-400 leading-tight mt-1">Server storage is healthy.</p>
                    </div>
                </div>
            </div>
            <div class="px-4 pb-4">
                <button class="w-full py-2 text-xs font-medium text-slate-600 dark:text-slate-300 hover:text-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">Run Diagnostics</button>
            </div>
        </div>
    </div>
</div>

@endsection
