@extends('layout.user')

@section('title', 'Daftar Buku')

@section('content')
<div class="min-h-screen bg-[#f8fafc] py-8">
    <div class="max-w-[1600px] mx-auto px-4 lg:px-8">

        <div class="grid grid-cols-12 gap-8 items-start">

            {{-- ================= MAIN CONTENT ================= --}}
            <main class="col-span-12 lg:col-span-8 space-y-8">

                {{-- Header --}}
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Daftar Buku</h1>
                    <p class="text-sm text-slate-500 mt-1">Pilih buku yang ingin kamu pinjam.</p>
                </div>

                {{-- Alert --}}
                @if (session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- ================= HERO: Buku Pilihan Minggu Ini ================= --}}
                @php
                    $featured = $buku->where('available_stock', '>', 0)->first() ?? $buku->first();
                @endphp

                @if ($featured)
                    <section class="bg-white border border-slate-200/90 rounded-3xl p-6 lg:p-7 relative shadow-sm">

                        {{-- Header --}}
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-lg font-bold text-slate-900 tracking-tight flex items-center gap-1.5">
                                Buku Pilihan <span class="text-blue-600 font-extrabold">Minggu Ini</span> ✨
                            </h2>
                            <div class="flex items-center gap-2">
                                <button aria-label="Previous"
                                        class="w-7 h-7 rounded-full border border-slate-200 flex items-center justify-center text-slate-400 hover:text-slate-700 hover:border-slate-300 transition"
                                        type="button">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path d="M15 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                                <div class="flex items-center gap-1 px-1">
                                    <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                    <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                                </div>
                                <button aria-label="Next"
                                        class="w-7 h-7 rounded-full border border-slate-200 flex items-center justify-center text-slate-400 hover:text-slate-700 hover:border-slate-300 transition"
                                        type="button">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Book Layout --}}
                        <div class="flex flex-col sm:flex-row gap-7 items-center sm:items-start">

                            {{-- Cover --}}
                            <div class="w-48 sm:w-52 h-64 sm:h-72 rounded-2xl bg-amber-50 border border-amber-100/70 p-4 shrink-0 flex flex-col justify-between text-center shadow-sm relative overflow-hidden group">
                                @if ($featured->cover_url)
                                    <img src="{{ $featured->cover_url }}" alt="{{ $featured->title }}"
                                         class="absolute inset-0 w-full h-full object-cover">
                                @else
                                    <div class="text-[9px] uppercase tracking-wider text-amber-800 font-semibold mt-2">
                                        {{ Str::limit($featured->title, 40) }}
                                    </div>
                                    <div class="my-auto py-2">
                                        <h3 class="text-2xl font-black text-amber-900 tracking-tight leading-none">
                                            {{ $featured->title }}
                                        </h3>
                                    </div>
                                    <div class="text-xs font-semibold text-slate-700 mb-2">{{ $featured->author }}</div>
                                @endif
                            </div>

                            {{-- Info & CTA --}}
                            <div class="flex-1 space-y-3.5 text-left w-full">

                                <div>
                                    <h3 class="text-2xl font-bold text-slate-900 tracking-tight">{{ $featured->title }}</h3>
                                    <p class="text-sm font-semibold text-blue-600 mt-0.5">{{ $featured->author }}</p>
                                </div>

                                {{-- Rating & Availability --}}
                                <div class="flex flex-wrap items-center gap-3 text-xs">
                                    <div class="flex items-center gap-1 font-semibold text-slate-700">
                                        <svg class="w-4 h-4 text-amber-400 fill-amber-400" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                        <span>{{ $featured->rating ?? '4.9' }}</span>
                                        <span class="text-slate-400 font-normal">({{ $featured->reviews_count ?? '2.430' }} ulasan)</span>
                                    </div>
                                    <span class="text-slate-300">|</span>
                                    <div class="flex items-center gap-1.5 text-slate-600 font-medium">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span class="text-slate-700 font-semibold">
                                            {{ $featured->available_stock }} Eksemplar Tersedia
                                        </span>
                                    </div>
                                </div>

                                {{-- Deskripsi --}}
                                <p class="text-xs text-slate-500 leading-relaxed max-w-xl">
                                    {{ $featured->description ?? 'Perubahan kecil yang konsisten dapat membawa hasil luar biasa. Buku ini akan membantumu membangun kebiasaan baik dan menguasai perilaku kecil yang menghasilkan perubahan besar.' }}
                                </p>

                                {{-- CTA --}}
                                <div class="flex flex-wrap items-center gap-3 pt-2">
                                    <button type="button"
                                            onclick="openBorrowModal(
                                                {{ $featured->id }},
                                                '{{ addslashes($featured->title) }}',
                                                '{{ addslashes($featured->author) }}',
                                                {{ $featured->available_stock }},
                                                '{{ $featured->cover_url ?? '' }}'
                                            )"
                                            @disabled($featured->available_stock <= 0)
                                            class="px-5 py-2.5 rounded-xl text-xs font-semibold flex items-center gap-2 shadow-sm transition
                                                {{ $featured->available_stock > 0
                                                        ? 'bg-blue-600 hover:bg-blue-700 text-white shadow-blue-500/30'
                                                        : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}">
                                        <span>{{ $featured->available_stock > 0 ? 'Pinjam Buku' : 'Tidak Tersedia' }}</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                    <button type="button"
                                            class="px-5 py-2.5 rounded-xl border border-slate-300 hover:border-slate-400 bg-white text-slate-700 text-xs font-semibold flex items-center gap-1.5 transition">
                                        <span>Lihat Detail</span>
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </section>
                @endif

                {{-- ================= Daftar Kategori ================= --}}
                @if ($kategori->isNotEmpty())
                    <section data-purpose="categories-section">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-slate-900 text-base">Kategori Buku</h3>
                            <a href="{{ route('main.kategori') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat semua</a>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3.5">
                            @foreach ($kategori->take(6) as $index => $k)
                                @php
                                    $palette = [
                                        ['bg' => 'bg-blue-50',    'text' => 'text-blue-600'],
                                        ['bg' => 'bg-purple-50',  'text' => 'text-purple-600'],
                                        ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600'],
                                        ['bg' => 'bg-amber-50',   'text' => 'text-amber-600'],
                                        ['bg' => 'bg-sky-50',     'text' => 'text   -sky-600'],
                                        ['bg' => 'bg-rose-50',    'text' => 'text-rose-500'],
                                    ];
                                    $color = $palette[$index % count($palette)];
                                @endphp

                                <a href="{{ route('main.buku', ['category_id' => $k->id]) }}"
                                   class="bg-white border border-slate-200/70 rounded-2xl p-4 text-center hover:shadow-sm hover:border-blue-200 transition cursor-pointer">
                                    <div class="w-12 h-12 mx-auto rounded-xl {{ $color['bg'] }} {{ $color['text'] }} flex items-center justify-center mb-2.5">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path d="M4 5.5A2.5 2.5 0 016.5 3H20v17H6.5A2.5 2.5 0 014 17.5v-12zM4 5.5v12M8 7h8m-8 4h8m-8 4h5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                    <h4 class="text-xs font-bold text-slate-800 leading-snug">{{ $k->name }}</h4>
                                    <p class="text-[11px] text-slate-400 mt-1">{{ $k->buku_count }} buku</p>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- ================= Koleksi Buku (Grid Kecil) ================= --}}
                <section class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-bold text-slate-900">Koleksi Buku</h2>
                        <span class="text-xs text-slate-400">{{ $buku->total() ?? $buku->count() }} buku</span>
                    </div>

                    @if ($buku->count() > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-3">
                            @foreach ($buku as $item)
                                <div class="bg-white border border-slate-200/90 rounded-xl p-3 flex flex-col shadow-sm hover:shadow-md transition-shadow">

                                    {{-- Cover --}}
                                    <div class="w-full aspect-[3/4] mb-2.5 bg-slate-100 rounded-lg overflow-hidden border border-slate-200/70">
                                        @if ($item->cover_url)
                                            <img src="{{ $item->cover_url }}"
                                                 alt="{{ $item->title }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-400">
                                                <span class="text-[10px]">No Cover</span>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Info --}}
                                    <h3 class="font-bold text-slate-900 text-[11px] leading-snug line-clamp-2">{{ $item->title }}</h3>
                                    <p class="text-[10px] text-slate-500 mt-0.5 line-clamp-1">{{ $item->author }}</p>
                                    <p class="text-[9px] text-slate-400 mt-0.5 line-clamp-1">Rak: {{ $item->rak->name ?? '-' }}</p>

                                    {{-- Stok --}}
                                    @if ($item->available_stock > 0)
                                        <span class="mt-1.5 inline-flex items-center gap-1 text-[9px] font-medium text-emerald-700 bg-emerald-50 border border-emerald-200/50 px-2 py-0.5 rounded-md w-fit">
                                            <span class="w-1 h-1 rounded-full bg-emerald-500"></span>
                                            {{ $item->available_stock }} tersedia
                                        </span>
                                    @else
                                        <span class="mt-1.5 inline-flex items-center gap-1 text-[9px] font-medium text-rose-700 bg-rose-50 border border-rose-200/50 px-2 py-0.5 rounded-md w-fit">
                                            <span class="w-1 h-1 rounded-full bg-rose-500"></span>
                                            Habis
                                        </span>
                                    @endif

                                    {{-- Tombol Pinjam --}}
                                    <button type="button"
                                            onclick="openBorrowModal(
                                                {{ $item->id }},
                                                '{{ addslashes($item->title) }}',
                                                '{{ addslashes($item->author) }}',
                                                {{ $item->available_stock }},
                                                '{{ $item->cover_url ?? '' }}'
                                            )"
                                            @disabled($item->available_stock <= 0)
                                            class="mt-2 w-full inline-flex items-center justify-center gap-1 px-2 py-1.5 rounded-lg text-[10px] font-semibold transition
                                                {{ $item->available_stock > 0
                                                        ? 'bg-blue-600 text-white hover:bg-blue-700 shadow-sm shadow-blue-500/30'
                                                        : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none"
                                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"/>
                                        </svg>
                                        {{ $item->available_stock > 0 ? 'Pinjam' : 'Habis' }}
                                    </button>

                                    {{-- Hidden form --}}
                                    <form id="pinjamForm-{{ $item->id }}" action="{{ route('pinjam') }}" method="POST" class="hidden">
                                        @csrf
                                        <input type="hidden" name="buku_id" value="{{ $item->id }}">
                                        <input type="hidden" name="tanggal_kembali" id="tanggalKembali-{{ $item->id }}">
                                    </form>
                                </div>
                            @endforeach
                        </div>

                        @if (method_exists($buku, 'hasPages') && $buku->hasPages())
                            <div class="mt-6">
                                {{ $buku->links() }}
                            </div>
                        @endif
                    @else
                        <div class="bg-white border border-slate-200/90 rounded-2xl p-10 text-center text-slate-500 text-sm">
                            Belum ada buku.
                        </div>
                    @endif
                </section>

            </main>

            {{-- ================= RIGHT SIDEBAR ================= --}}
            <aside class="col-span-12 lg:col-span-4 space-y-6">

                {{-- Widget: Pengumuman --}}
                <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <a href="{{ route('main.pengumuman') }}" class="font-bold text-slate-900 text-sm hover:text-blue-600">Pengumuman</a>
                        <a href="{{ route('main.pengumuman') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat semua</a>
                    </div>
                    <div class="space-y-4">
                        @forelse ($pengumuman ?? collect() as $p)
                            <a href="{{ route('main.pengumuman') }}" class="flex items-start gap-3 rounded-lg hover:bg-slate-50">
                                <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-800 leading-snug">{{ $p->judul }}</h4>
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ optional($p->created_at)->diffForHumans() }}</p>
                                </div>
                            </a>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada pengumuman.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Widget: Rekomendasi Untukmu (gaya Ketersediaan Buku) --}}
                <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 ring-4 ring-emerald-50"></span>
                            <h3 class="text-xs font-bold text-slate-800">Rekomendasi Untukmu</h3>
                        </div>
                        <a href="#" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat semua</a>
                    </div>

                    <div class="space-y-3">
                        @forelse ($buku->take(5) as $rec)
                            @php
                                $coverColors = [
                                    ['bg' => 'bg-amber-400',  'text' => 'text-slate-900'],
                                    ['bg' => 'bg-teal-900',   'text' => 'text-teal-100'],
                                    ['bg' => 'bg-slate-800',  'text' => 'text-sky-200'],
                                    ['bg' => 'bg-amber-800',  'text' => 'text-amber-100'],
                                    ['bg' => 'bg-emerald-700','text' => 'text-emerald-50'],
                                    ['bg' => 'bg-indigo-600', 'text' => 'text-indigo-50'],
                                ];
                                $color = $coverColors[$loop->index % count($coverColors)];
                            @endphp

                            <div class="flex items-center justify-between p-2 hover:bg-slate-50 rounded-xl transition">

                                {{-- Kiri: mini cover + info --}}
                                <div class="flex items-center gap-3 min-w-0">
                                    @if ($rec->cover_url)
                                        <div class="w-11 h-14 rounded-lg shrink-0 overflow-hidden shadow-sm">
                                            <img src="{{ $rec->cover_url }}" alt="{{ $rec->title }}"
                                                 class="w-full h-full object-cover">
                                        </div>
                                    @else
                                        <div class="w-11 h-14 {{ $color['bg'] }} {{ $color['text'] }} rounded-lg shrink-0 flex items-center justify-center text-[8px] font-bold text-center px-1 shadow-sm leading-tight">
                                            {{ Str::limit($rec->title, 24) }}
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <h5 class="text-xs font-bold text-slate-800 line-clamp-1">{{ $rec->title }}</h5>
                                        <p class="text-[11px] text-slate-400 line-clamp-1">{{ $rec->author }}</p>
                                    </div>
                                </div>

                                {{-- Kanan: badge stok --}}
                                @if ($rec->available_stock > 0)
                                    <span class="shrink-0 ml-2 px-2.5 py-1 rounded-md text-[11px] font-medium text-emerald-700 bg-emerald-50 border border-emerald-200/50 whitespace-nowrap">
                                        {{ $rec->available_stock }} Eksemplar
                                    </span>
                                @else
                                    <span class="shrink-0 ml-2 px-2.5 py-1 rounded-md text-[11px] font-medium text-rose-700 bg-rose-50 border border-rose-200/50 whitespace-nowrap">
                                        Habis
                                    </span>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada rekomendasi.</p>
                        @endforelse
                    </div>
                </div>

            </aside>
        </div>
    </div>
</div>

{{-- ================= BEGIN: BorrowModal ================= --}}
<div class="fixed inset-0 bg-slate-900/40 backdrop-blur-[2px] z-50 hidden items-center justify-center p-4"
     id="borrowModal">
    <div class="w-full max-w-[550px] bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden transform transition-all scale-95 opacity-0 duration-200"
         id="borrowModalContent">

        {{-- Modal Header --}}
        <div class="px-6 pt-5 pb-3 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Pinjam Buku</h3>
            <button type="button" onclick="closeBorrowModal()"
                    class="text-slate-400 hover:text-slate-600 transition-colors p-1 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                </svg>
            </button>
        </div>

        {{-- Modal Body --}}
        <div class="px-6 py-2 space-y-4">

            {{-- Book Preview --}}
            <div class="flex items-center gap-4">
                <div class="w-20 h-28 bg-[#faf4e8] rounded-lg border border-amber-200/70 shadow-sm flex flex-col justify-between p-2 shrink-0 overflow-hidden"
                     id="modalCover">
                    <div class="text-[6px] text-amber-900/50 uppercase font-semibold tracking-wider text-center leading-none">
                        Tiny Changes,<br/>Remarkable Results
                    </div>
                    <div class="text-center my-auto">
                        <div class="font-serif text-xs font-bold text-amber-950 tracking-tight leading-tight"
                             id="modalTitle">Atomic<br/>Habits</div>
                    </div>
                    <div class="text-[7px] font-semibold text-center text-slate-800 leading-none"
                         id="modalAuthor">James Clear</div>
                </div>

                <div class="space-y-1">
                    <h4 class="text-lg font-bold text-slate-900 leading-snug" id="modalBookTitle">Atomic Habits</h4>
                    <p class="text-xs text-slate-500 font-medium" id="modalBookAuthor">James Clear</p>
                    <div class="flex items-center gap-3 pt-1 text-xs">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Tersedia
                        </span>
                        <span class="text-slate-300">|</span>
                        <span class="text-xs text-slate-600 font-medium">
                            <span id="modalStock">12</span> Eksemplar Tersedia
                        </span>
                    </div>
                </div>
            </div>

            {{-- Date Inputs --}}
            <div class="grid grid-cols-2 gap-3.5 pt-1">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Pinjam</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <input class="w-full pl-9 pr-3 py-2 text-xs font-medium text-slate-800 bg-slate-50 border border-slate-300 rounded-xl cursor-not-allowed"
                               id="inputTanggalPinjam" type="text" readonly/>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Jatuh Tempo</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <input class="w-full pl-9 pr-3 py-2 text-xs font-medium text-slate-800 bg-white border border-slate-300 rounded-xl focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               id="inputTanggalKembali" type="date"/>
                    </div>
                </div>
            </div>

            {{-- Info Callout --}}
            <div class="bg-blue-50/70 border border-blue-100/90 rounded-xl p-3.5 flex items-start gap-3">
                <div class="text-blue-600 shrink-0 mt-0.5">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path clip-rule="evenodd" fill-rule="evenodd"
                              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"/>
                    </svg>
                </div>
                <div class="space-y-1">
                    <h5 class="text-xs font-bold text-slate-800">Informasi Peminjaman</h5>
                    <ul class="text-[11px] text-slate-600 space-y-0.5 list-disc pl-3.5 leading-relaxed">
                        <li>Anda dapat meminjam buku selama 14 hari.</li>
                        <li>Buku dapat diperpanjang maksimal 2 kali jika tidak ada reservasi.</li>
                        <li>Jika terlambat mengembalikan buku, dikenakan denda Rp2.000 per hari.</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Modal Footer --}}
        <div class="px-6 py-4 bg-white flex items-center justify-end gap-2.5">
            <button type="button" onclick="closeBorrowModal()"
                    class="px-5 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition-colors shadow-sm">
                Batal
            </button>
            <button type="button" onclick="confirmBorrow()"
                    class="px-5 py-2 text-xs font-semibold text-white bg-blue-600 rounded-xl hover:bg-blue-700 transition-colors flex items-center gap-1.5 shadow-sm shadow-blue-600/30">
                <svg class="w-3.5 h-3.5 stroke-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Konfirmasi Pinjaman
            </button>
        </div>
    </div>
</div>
{{-- ================= END: BorrowModal ================= --}}

<script>
    let currentBookId = null;

    function formatTanggal(date) {
        return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    }

    function openBorrowModal(id, title, author, stock, coverUrl) {
        currentBookId = id;

        document.getElementById('modalBookTitle').textContent = title;
        document.getElementById('modalBookAuthor').textContent = author;
        document.getElementById('modalStock').textContent = stock;

        const coverEl = document.getElementById('modalCover');
        if (coverUrl && coverUrl.trim() !== '') {
            coverEl.innerHTML = `<img src="${coverUrl}" class="w-full h-full object-cover rounded-lg" alt="${title}">`;
        } else {
            coverEl.innerHTML = `
                <div class="text-[6px] text-amber-900/50 uppercase font-semibold tracking-wider text-center leading-none">${title}</div>
                <div class="text-center my-auto">
                    <div class="font-serif text-xs font-bold text-amber-950 tracking-tight leading-tight">${title}</div>
                </div>
                <div class="text-[7px] font-semibold text-center text-slate-800 leading-none">${author}</div>
            `;
        }

        const today = new Date();
        const tanggalKembali = new Date();
        tanggalKembali.setDate(today.getDate() + 14);

        document.getElementById('inputTanggalPinjam').value = formatTanggal(today);
        const inputKembali = document.getElementById('inputTanggalKembali');
        inputKembali.value = tanggalKembali.toISOString().split('T')[0];
        inputKembali.min = today.toISOString().split('T')[0];

        const modal = document.getElementById('borrowModal');
        const content = document.getElementById('borrowModalContent');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeBorrowModal() {
        const modal = document.getElementById('borrowModal');
        const content = document.getElementById('borrowModalContent');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 200);
        currentBookId = null;
    }

    function confirmBorrow() {
        if (!currentBookId) return;
        const tanggal = document.getElementById('inputTanggalKembali').value;
        if (!tanggal) {
            alert('Silakan pilih tanggal jatuh tempo.');
            return;
        }
        document.getElementById('tanggalKembali-' + currentBookId).value = tanggal;
        document.getElementById('pinjamForm-' + currentBookId).submit();
    }

    document.getElementById('borrowModal')?.addEventListener('click', function (e) {
        if (e.target === this) closeBorrowModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeBorrowModal();
    });
</script>
@endsection
