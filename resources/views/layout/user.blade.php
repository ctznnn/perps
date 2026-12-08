<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css?family=Plus+Jakarta+Sans&display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css?family=Liberation+Sans&display=swap" rel="stylesheet" />
<title>@yield('title')</title>
</head>
<body class="bg-slate-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-full max-w-[256px] min-h-screen bg-white shadow-lg flex flex-col rounded-2xl overflow-hidden shrink-0 m-3">

        <!-- Header -->
        <div class="p-3">
            <div class="flex items-center gap-3 rounded-xl p-2">
                <div class="w-10 h-10 shrink-0 flex items-center justify-center rounded-xl bg-blue-600">
                    <div class="w-5 h-5 rounded-md bg-white"></div>
                </div>
                <div class="min-w-0 leading-tight">
                    <h2 class="text-base font-bold text-slate-900">Perpustakaan</h2>
                    <h2 class="text-base font-bold text-slate-900">Cerdas</h2>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 pb-4 space-y-1 overflow-y-auto">

            <!-- Beranda -->
            <a href="{{ route('main.dashboard') }}"
               class="flex items-center gap-3 min-h-[44px] px-3 rounded-xl
               {{ request()->routeIs('main.dashboard') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50' }}">

                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/>
                </svg>
                <span class="text-sm font-semibold">Beranda</span>
            </a>

            <!-- Kategori -->
            <a href="{{ route('main.kategori') }}"
               class="flex items-center gap-3 min-h-[54px] px-3 rounded-xl
               {{ request()->routeIs('main.kategori*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50' }}">

                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                <div class="min-w-0 leading-tight">
                    <div class="text-sm font-medium">Kategori</div>
                    <div class="text-[11px] {{ request()->routeIs('kategori.*') ? 'text-blue-100' : 'text-slate-400' }}">Jelajahi berdasarkan kategori</div>
                </div>
            </a>

            <!-- Rak -->
            <a href="{{ route('main.rak') }}"
               class="flex items-center gap-3 min-h-[54px] px-3 rounded-xl
               {{ request()->routeIs('main.rak') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50' }}">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 5h16v14H4zM4 10h16M4 15h16"/>
                </svg>
                <div class="min-w-0 leading-tight">
                    <div class="text-sm font-medium">Rak</div>
                    <div class="text-[11px] text-slate-400">Lihat daftar rak buku</div>
                </div>
            </a>

            <!-- Peminjaman -->
            <a href="{{ route('main.pengajuan') }}"
               class="flex items-center gap-3 min-h-[54px] px-3 rounded-xl
               {{ request()->routeIs('main.pengajuan.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50' }}">

                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="5" y="4" width="14" height="17" rx="2"/>
                    <path d="M9 4.5h6M8 10h8M8 14h8M8 18h5"/>
                </svg>
                <div class="min-w-0 leading-tight">
                    <div class="text-sm font-medium">Peminjaman</div>
                    <div class="text-[11px] {{ request()->routeIs('main.peminjaman.*') ? 'text-blue-100' : 'text-slate-400' }}">Riwayat peminjaman</div>
                </div>
            </a>

            <!-- Riwayat -->
            <a href="{{ route('main.riwayat') }}"
               class="flex items-center gap-3 min-h-[54px] px-3 rounded-xl
               {{ request()->routeIs('main.riwayat.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50' }}">

                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 12a9 9 0 1 0 2.6-6.4L3 8"/>
                    <path d="M3 3v5h5M12 7v5l3 2"/>
                </svg>
                <div class="min-w-0 leading-tight">
                    <div class="text-sm font-medium">Riwayat</div>
                    <div class="text-[11px] {{ request()->routeIs('main.riwayat.*') ? 'text-blue-100' : 'text-slate-400' }}">Lihat riwayat peminjaman</div>
                </div>
            </a>

            <!-- Akun -->
            <a href="{{ route('auth.akun') }}"
               class="flex items-center gap-3 min-h-[54px] px-3 rounded-xl
               {{ request()->routeIs('auth.akun*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50' }}">

                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M5 21a7 7 0 0 1 14 0"/>
                </svg>
                <div class="min-w-0 leading-tight">
                    <div class="text-sm font-medium">Akun</div>
                    <div class="text-[11px] {{ request()->routeIs('auth.akun*') ? 'text-blue-100' : 'text-slate-400' }}">Profil &amp; pengaturan</div>
                </div>
            </a>

        </nav>

        <!-- Profile Footer -->
        <div class="mt-auto border-t border-slate-100 bg-slate-50 p-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 shrink-0 rounded-full bg-slate-200"></div>
                <div class="min-w-0 leading-tight">
                    <div class="text-xs font-bold text-slate-800 truncate">
                        {{ Auth::user()->name }}
                    </div>
                    <div class="text-[10px] text-slate-400 truncate">
                        Anggota sejak Mei 2023
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Konten -->
    <main class="flex-1 min-w-0 p-3 overflow-y-auto">
        @yield('content')
    </main>

</div>

</body>
</html>
