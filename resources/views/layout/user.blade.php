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

            <!-- Denda -->
            <a href="{{ route('main.denda') }}"
               class="flex items-center gap-3 min-h-[54px] px-3 rounded-xl
               {{ request()->routeIs('main.denda') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50' }}">

                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v10M15 9.5c0-1.38-1.34-2.5-3-2.5S9 8.12 9 9.5 10.34 12 12 12s3 1.12 3 2.5S13.66 17 12 17s-3-1.12-3-2.5"/>
                </svg>
                <div class="min-w-0 leading-tight">
                    <div class="text-sm font-medium">Denda</div>
                    <div class="text-[11px] {{ request()->routeIs('main.denda') ? 'text-blue-100' : 'text-slate-400' }}">Informasi denda keterlambatan</div>
                </div>
            </a>

            <!-- Pengumuman -->
            <a href="{{ route('main.pengumuman') }}"
               class="flex items-center gap-3 min-h-[54px] px-3 rounded-xl
               {{ request()->routeIs('main.pengumuman') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50' }}">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div class="min-w-0 leading-tight">
                    <div class="text-sm font-medium">Pengumuman</div>
                    <div class="text-[11px] {{ request()->routeIs('main.pengumuman') ? 'text-blue-100' : 'text-slate-400' }}">Informasi perpustakaan</div>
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
