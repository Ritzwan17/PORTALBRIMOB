<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Profil Sekolah - SMKN 2 Jakarta</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700,0..1&display=swap" rel="stylesheet"/>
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
    .glass-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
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

    <!-- Main Content Area -->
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
            <div class="absolute inset-0 z-0 overflow-hidden rounded-3xl">
                <div class="w-full h-full bg-cover bg-center" data-alt="Iconic colonial style school building with modern expansion" style='background-image: linear-gradient(to right, rgba(0,0,0,0.8), rgba(0,0,0,0.2)), url("https://lh3.googleusercontent.com/aida-public/AB6AXuCPGosCvN8xEBYQsZBojfitzKsQXhlxS6oteeMDFWcEVKeMbXfI1b-o16rKqb2h3eVtpqeU3Pd9ZgoOKv04mltj5lrcuGpzLen2anVAIzApbtBM2PR0Aj994Yi01TJhE850Ee_8xOE7xrdblzZfCxnAOXjEMh2C6GVWWWR8ZG0SDSgGr5RgzzpYmB77cy203XlVWIPm45RmUvPTokHr-_gIaixTp0meK8fYA577kVcss1F-ZzXrr-vwiq4tfXoaY7-P9sUvrIw3BFcZ");'></div>
            </div>
            
            <div class="relative z-10 w-full px-6 py-12 max-w-6xl mx-auto">
                <nav class="flex mb-4 text-white/70 text-sm gap-2">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
                    <span>/</span>
                    <span class="text-white font-semibold">Profil Sekolah</span>
                </nav>
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-4 tracking-tight drop-shadow-md">Profil Sekolah</h1>
                <p class="text-white/90 text-lg max-w-2xl leading-relaxed drop-shadow-md font-medium">Mengenal lebih dekat SMKN 2 Jakarta: Sejarah panjang, komitmen terhadap kualitas, dan masa depan pendidikan vokasi.</p>
            </div>
        </section>

        <div class="max-w-6xl mx-auto flex flex-col gap-12 mb-12">
            <!-- Visi & Misi Section -->
            <section class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">
                <div class="glass-panel p-8 rounded-3xl flex flex-col justify-center border-l-4 border-l-primary shadow-xl">
                    <div class="size-12 rounded-full bg-primary/10 flex items-center justify-center mb-6 text-primary">
                        <span class="material-symbols-outlined text-3xl">visibility</span>
                    </div>
                    <h2 class="text-2xl font-bold mb-4 text-slate-900">Visi Kami</h2>
                    <p class="text-slate-700 leading-relaxed text-lg italic font-medium">
                        "Menjadi lembaga pendidikan kejuruan yang menghasilkan lulusan kompeten, berakhlak mulia, dan siap bersaing di era industri global serta berjiwa wirausaha."
                    </p>
                </div>
                <div class="glass-panel p-8 rounded-3xl shadow-xl">
                    <div class="size-12 rounded-full bg-primary/10 flex items-center justify-center mb-6 text-primary">
                        <span class="material-symbols-outlined text-3xl">task_alt</span>
                    </div>
                    <h2 class="text-2xl font-bold mb-4 text-slate-900">Misi Sekolah</h2>
                    <ul class="space-y-4">
                        <li class="flex gap-4">
                            <span class="text-primary font-bold">01.</span>
                            <p class="text-slate-700 font-medium">Menyelenggarakan pembelajaran berbasis teknologi terkini dan kebutuhan industri.</p>
                        </li>
                        <li class="flex gap-4">
                            <span class="text-primary font-bold">02.</span>
                            <p class="text-slate-700 font-medium">Membangun karakter peserta didik yang disiplin, religius, dan berintegritas tinggi.</p>
                        </li>
                        <li class="flex gap-4">
                            <span class="text-primary font-bold">03.</span>
                            <p class="text-slate-700 font-medium">Menjalin kemitraan strategis dengan dunia usaha dan dunia industri (DUDI).</p>
                        </li>
                    </ul>
                </div>
            </section>

            <!-- Sejarah Section -->
            <section class="flex flex-col md:flex-row gap-12 items-center bg-white/40 p-6 md:p-8 rounded-3xl backdrop-blur-md">
                <div class="w-full md:w-1/2">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl">
                        <div class="aspect-[4/3] bg-cover bg-center" data-alt="Old black and white photo of school founders and classic building architecture" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuB7WjOFZVeGGwk8XF7WtNX1qIvRVjDKQR7pHXWmVMKtqckcJUT7s9mJ5hdWzKilHaDxlpX024R8iYvOstqoxH6Rf9encJd-Xyu5Y0Y6V94_Y23cu5zIt7C7tCuQtER7_8pDiwaS9jkkiVc6BdWAtHMgC4-D5O7jJGmNhXuRQm6ec0Dg4zedRn0JIPtCWIrQ0lvnrpUsKfpJ2pNeWFGXIOGE5pqVuDb9iUxks03Z4nbl1oK8tlabBnGkK1pGp9TrRJV2eIVzgSRFk_-e");'></div>
                        <div class="absolute bottom-4 right-4 bg-white/90 backdrop-blur px-4 py-2 rounded-lg text-xs font-bold text-slate-900 uppercase tracking-widest">Est. 1985</div>
                    </div>
                </div>
                <div class="w-full md:w-1/2 flex flex-col gap-6">
                    <div class="inline-block bg-primary/10 text-primary px-4 py-1 rounded-full text-xs font-bold uppercase tracking-widest w-fit">Sejarah Singkat</div>
                    <h2 class="text-3xl font-bold text-slate-900">Jejak Langkah Menuju Kesuksesan</h2>
                    <div class="text-slate-700 font-medium leading-relaxed space-y-4">
                        <p>Didirikan pada tahun 1985, SMKN 2 Jakarta lahir dari visi mulia untuk menyediakan pendidikan vokasi berkualitas di wilayah yang sedang berkembang pesat secara industrial.</p>
                        <p>Berawal dari satu gedung sederhana, kini sekolah telah berkembang menjadi kompleks pendidikan modern yang melayani lebih dari 2.000 siswa aktif dan telah meluluskan ribuan alumni yang sukses di berbagai sektor industri.</p>
                        <p>Dedikasi kami selama lebih dari tiga dekade telah membawa SMKN 2 Jakarta meraih berbagai penghargaan nasional sebagai sekolah rujukan pendidikan vokasi terbaik.</p>
                    </div>
                </div>
            </section>

            <!-- Struktur Organisasi Section -->
            <section class="flex flex-col gap-10 mt-6">
                <div class="text-center max-w-2xl mx-auto bg-white/50 backdrop-blur-md p-6 rounded-3xl">
                    <h2 class="text-3xl font-bold text-slate-900 mb-4">Struktur Organisasi</h2>
                    <p class="text-slate-700 font-medium">Kepemimpinan yang berdedikasi untuk menciptakan lingkungan belajar yang optimal dan inovatif.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <!-- Headmaster -->
                    <div class="md:col-span-4 flex justify-center mb-8">
                        <div class="w-full max-w-sm glass-panel rounded-2xl p-6 text-center border-t-4 border-t-primary shadow-lg bg-white/70">
                            <div class="size-24 rounded-full mx-auto mb-4 bg-slate-200 bg-cover bg-center border-4 border-white shadow-xl" data-alt="Portrait of the School Principal in professional attire" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDK1x5sYDqK9yMevdA_0Buuq2jHZzsCnwd6b1kQVInZZRbr46xRYohCxEFJkNs_d_FBi25Fw_3hTjRWKhWxkdjKwmPX4IJBq1QmcYGzn7vSRgwWlCyZdWKzFBS_bbglTu5o7u7jnPk265FVXKVi3NVG9wB1fQmuzfoDAuNS9q1-rBlq5NfPVtADWcuVED3SOp4fcCIheNV0Kj35nCmEI8sVctOWZhdKf-AxvkteDX2Xm9aEmSAASQ5SoxK3Np-bdGtSF-fZvz0bEoHq");'></div>
                            <h3 class="font-bold text-xl text-slate-900">Drs. H. Ahmad Fauzi, M.Pd</h3>
                            <p class="text-primary font-bold text-sm">Kepala Sekolah</p>
                        </div>
                    </div>
                    <!-- Deputies -->
                    <div class="glass-panel rounded-2xl p-6 text-center shadow-md bg-white/50 hover:-translate-y-1 transition-transform">
                        <div class="size-20 rounded-full mx-auto mb-4 bg-slate-200 bg-cover bg-center border-2 border-white shadow-md" data-alt="Portrait of Vice Principal of Academic Affairs" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAqDdxKnU7HWWDsSN9d6JKGDrmH1w1lboGRnhoj8_MGi3xVJB0UM8ENtbEKhG7Q9WQlYW5TfH5x1_VAWV6nqvppaukv884deIjsYb1f3TV-cj7vLN99KkR_VBVpWK6EFDvFpiZnUadqIP_rHcT6Nk0TI4oqL_Kg41NJQwUj-cigNY23YRHK_GG3szCi9zjs0Fm9cY-snFtV0gwSNKCqIAxSY3bgt94sA-GUb1qa81L5Cdzv_BTkpByLLG-a4x48_6SkhFJw2Q4zoAPv");'></div>
                        <h4 class="font-bold text-slate-900 text-sm">Siti Rahayu, S.Pd</h4>
                        <p class="text-slate-600 font-medium text-xs">Waka Kurikulum</p>
                    </div>
                    <div class="glass-panel rounded-2xl p-6 text-center shadow-md bg-white/50 hover:-translate-y-1 transition-transform">
                        <div class="size-20 rounded-full mx-auto mb-4 bg-slate-200 bg-cover bg-center border-2 border-white shadow-md" data-alt="Portrait of Vice Principal of Student Affairs" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCRQADUWtGRi5unxiLAainIrbMORogG4hGDIjm1YXEQfb_EZGeuzziSktFSp6bi13O9tUNHmlUOVdFip0V0-rnwWHPxe1ZSLpXw1G6vauu_yJNuqWCmq72yLOU-znWCZy_lGzL8-8yEkSxzuUBKBOxI3LdDx9AkdLzpYvlgvVQPR2gif4GJy04YVKD6jZvKSIaU-BaeY623_Sfyxjt5CZrHGm-ktnFA0ZSnENsBBP_o7nWgSTGNE7Uo5pSyFpPcwRbw5ef_eeAE4chc");'></div>
                        <h4 class="font-bold text-slate-900 text-sm">Budi Santoso, M.T</h4>
                        <p class="text-slate-600 font-medium text-xs">Waka Kesiswaan</p>
                    </div>
                    <div class="glass-panel rounded-2xl p-6 text-center shadow-md bg-white/50 hover:-translate-y-1 transition-transform">
                        <div class="size-20 rounded-full mx-auto mb-4 bg-slate-200 bg-cover bg-center border-2 border-white shadow-md" data-alt="Portrait of Vice Principal of Public Relations" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuArtEV4PZyVhUBOzfvKyo0rySkYhW_mSBQn7a5MP3FhZzV6N58910xDc90uVtstNAyosHR8OQLNnxU524pTpsAMTEUhdiJy9tHgGKZ4lzkhu55eSCSlk24YvuBB7NDDd5JoZC9UYNMOqFT3jrjkYQ9EkEWFjNBU9yb4RQkSVgNYaWDHppkz9AnCYnOdDrjl5f7AOhKw0aUjn6P_Un7Xw5WUyuNR_8-C2agOArhltUSxM001MBCd7iCEI4Z5rFenZIyx1s39JSLwpFwq");'></div>
                        <h4 class="font-bold text-slate-900 text-sm">Indah Permata, M.M</h4>
                        <p class="text-slate-600 font-medium text-xs">Waka Hubungan Industri</p>
                    </div>
                    <div class="glass-panel rounded-2xl p-6 text-center shadow-md bg-white/50 hover:-translate-y-1 transition-transform">
                        <div class="size-20 rounded-full mx-auto mb-4 bg-slate-200 bg-cover bg-center border-2 border-white shadow-md" data-alt="Portrait of Vice Principal of Facilities" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCxgUB6Fef7nD4zNENbtjlmlzEk5-LUVGjjZsDtB9lXL_MCkaWOAHT5Jnk3sBNjolPclsj5kG-B9OagKF0UeuZi31n3tMXL3eBU6sdA0em-umqsXhdqMXZLVkdgLFQt0qWJLXkbIgZ35SLtuu144vSHZD-EbZE4P-o0rduZdVV8rzFYn5th_KJTCf1bGNOXWPCQiXymM9gAkHIfOXXxZEKw_s8ahUpkwxRAMp6_AO-9o7Ob6i4jgmbB8kDfCPgH_fLt4U6asDc9xXQf");'></div>
                        <h4 class="font-bold text-slate-900 text-sm">Ir. Hendra Wijaya</h4>
                        <p class="text-slate-600 font-medium text-xs">Waka Sarpras</p>
                    </div>
                </div>
            </section>

            <!-- Footer Call to Action -->
            <section class="bg-primary rounded-3xl p-8 md:p-12 text-white overflow-hidden relative mt-8 shadow-xl">
                <div class="absolute top-0 right-0 -mr-20 -mt-20 size-64 bg-white/10 rounded-full blur-3xl"></div>
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                    <div class="text-center md:text-left">
                        <h2 class="text-3xl font-bold mb-2 drop-shadow-sm">Ingin menjadi bagian dari kami?</h2>
                        <p class="text-white/90 font-medium drop-shadow-sm">Pendaftaran Peserta Didik Baru (PPDB) Tahun Ajaran {{ date('Y') }}/{{ date('Y')+1 }} telah dibuka.</p>
                    </div>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('ppdb') }}" class="bg-white text-primary font-bold px-8 py-4 rounded-xl hover:bg-slate-100 transition-colors shadow-lg shadow-black/20">Daftar Sekarang</a>
                    </div>
                </div>
            </section>
        </div>

        <!-- Footer -->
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
</body>
</html>
