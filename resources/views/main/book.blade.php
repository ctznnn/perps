
@extends('layout.user')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    {{-- ============ KOLOM KIRI + TENGAH (8 kolom) ============ --}}
    <div class="lg:col-span-8 space-y-8">


        {{-- KATEGORI --}}
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Kategori</h2>
                <a href="{{ route('main.buku') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3.5">
                @foreach($kategori as $k)
                    <a href="{{ route('main.buku', ['category_id' => $k->id]) }}"
                       class="bg-white hover:ring-2 hover:ring-blue-500/20 rounded-2xl p-4 flex flex-col items-center text-center transition">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-3 text-lg">
                            📖
                        </div>
                        <span class="text-xs font-bold text-slate-800 leading-tight">{{ $k->name }}</span>
                        <span class="text-[11px] text-slate-400 mt-1">{{ $k->buku_count }} buku</span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- RAK --}}
        @if(isset($rak) && $rak->isNotEmpty())
            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-slate-900">Rak Buku</h2>
                    <a href="{{ route('main.rak') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    @foreach($rak as $r)
                        <a href="{{ route('main.rak') }}" class="bg-white border border-slate-200/60 rounded-2xl p-4 hover:ring-2 hover:ring-blue-500/20 transition">
                            <p class="text-xs font-bold text-slate-800 truncate">{{ $r->name }}</p>
                            <p class="text-[11px] text-slate-400 mt-1 truncate">{{ $r->lokasi ?? '-' }}</p>
                            <p class="text-[11px] text-sky-600 mt-2">{{ $r->buku_count }} buku</p>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- KETERSEDIAAN --}}
        <section class="space-y-4">
            <h2 class="text-base font-bold text-slate-900">Ketersediaan Buku</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- TERSEDIA --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/60 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <h3 class="text-xs font-bold text-slate-800">Tersedia</h3>
                        </div>
                        <a href="{{ route('main.buku') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
                    </div>
                    <div class="space-y-3">
                        @forelse($tersedia as $b)
                            <div class="flex items-center justify-between gap-3 p-2 rounded-xl hover:bg-slate-50 transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-11 h-14 shrink-0 rounded-lg bg-amber-400 text-slate-900 font-bold text-[8px] flex items-center justify-center text-center p-1 overflow-hidden">
                                        @if($b->cover_url)
                                            <img src="{{ $b->cover_url }}" class="w-full h-full object-cover rounded" alt="{{ $b->title }}">
                                        @else
                                            {{ Str::limit($b->title, 15) }}
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 truncate">{{ $b->title }}</p>
                                        <p class="text-[11px] text-slate-400 truncate">{{ $b->author }}</p>
                                        <p class="text-[10px] text-sky-600 truncate">Rak: {{ $b->rak->name ?? '-' }}</p>
                                    </div>
                                </div>
                                <span class="shrink-0 px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-medium">
                                    {{ $b->available_stock }} Eksemplar
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 text-center py-4">Belum ada buku tersedia.</p>
                        @endforelse
                    </div>
                </div>

                {{-- SEDANG DIPINJAM --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/60 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                            <h3 class="text-xs font-bold text-slate-800">Sedang Dipinjam</h3>
                        </div>
                        <a href="{{ route('main.pengajuan') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
                    </div>
                    <div class="space-y-3">
                        @forelse($dipinjam as $item)
                            <div class="flex items-center justify-between gap-3 p-2 rounded-xl hover:bg-slate-50 transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-11 h-14 shrink-0 rounded-lg bg-slate-800 text-sky-200 font-bold text-[7px] flex items-center justify-center text-center p-1 leading-tight overflow-hidden">
                                        @if($item->buku->cover_url)
                                            <img src="{{ $item->buku->cover_url }}" class="w-full h-full object-cover rounded" alt="{{ $item->buku->title }}">
                                        @else
                                            {{ Str::limit($item->buku->title, 15) }}
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 truncate">{{ $item->buku->title }}</p>
                                        <p class="text-[11px] text-slate-400 truncate">{{ $item->buku->author }}</p>
                                    </div>
                                </div>
                                <span class="shrink-0 px-2.5 py-1 rounded-md bg-rose-50 text-rose-700 text-[11px] font-medium text-right leading-tight">
                                    @php
                                        $sisa = now()->diffInDays(\Carbon\Carbon::parse($item->peminjaman->tanggal_kembali), false);
                                    @endphp
                                    {{ $sisa >= 0 ? 'Estimasi '.$sisa.' hari lagi' : 'Terlambat '.abs($sisa).' hari' }}
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 text-center py-4">Tidak ada buku dipinjam.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- ============ SIDEBAR KANAN (4 kolom) ============ --}}
    <aside class="lg:col-span-4 space-y-6">

        {{-- PENGUMUMAN --}}
        <section class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/60 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Pengumuman</h2>
                <a href="#" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
            </div>
            <ul class="space-y-4">
                @forelse($pengumuman as $p)
                    <li class="flex items-start gap-3">
                        <span class="w-9 h-9 shrink-0 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm">
                            📢
                        </span>
                        <div>
                            <p class="text-xs font-bold text-slate-800 leading-snug">{{ $p->judul }}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">{{ $p->created_at->diffForHumans() }}</p>
                        </div>
                    </li>
                @empty
                    <li class="text-xs text-slate-400 text-center py-2">Belum ada pengumuman.</li>
                @endforelse
            </ul>
        </section>

        {{-- PEMINJAMAN AKTIF --}}
        <section class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/60 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Peminjaman Aktif</h2>
                <a href="{{ route('main.pengajuan') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
            </div>
            <div class="space-y-3">
                @forelse($peminjamanAktif as $item)
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-14 shrink-0 rounded-lg bg-teal-900 text-teal-100 font-bold text-[8px] flex items-center justify-center overflow-hidden">
                            @if($item->buku->cover_url)
                                <img src="{{ $item->buku->cover_url }}" class="w-full h-full object-cover" alt="{{ $item->buku->title }}">
                            @else
                                {{ Str::limit($item->buku->title, 10) }}
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-800 truncate">{{ $item->buku->title }}</p>
                            <p class="text-[11px] text-slate-400 truncate">{{ $item->buku->author }}</p>
                            <p class="text-[11px] font-medium text-rose-600 mt-0.5">
                                Jatuh tempo: {{ \Carbon\Carbon::parse($item->peminjaman->tanggal_kembali)->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-2">Tidak ada peminjaman aktif.</p>
                @endforelse
            </div>
            <a href="{{ route('main.pengajuan') }}"
               class="block text-center w-full py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-slate-700 text-xs font-semibold transition">
                Kelola Peminjaman
            </a>
        </section>

        {{-- REKOMENDASI --}}

    </aside>
</div>
@endsection
