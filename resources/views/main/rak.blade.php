@extends('layout.user')

@section('title', 'Daftar Rak')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Daftar Rak Buku</h1>
        <p class="text-sm text-gray-500 mt-1">Temukan lokasi dan koleksi buku berdasarkan rak.</p>
    </div>

    @forelse ($rak as $r)
        <section class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">{{ $r->name ?? '-' }}</h2>
                    <p class="text-xs text-slate-500 mt-1">{{ $r->lokasi ?? '-' }}</p>
                </div>
                <span class="shrink-0 rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700">
                    {{ $r->buku_count }} buku
                </span>
            </div>

            @if ($r->buku->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @foreach ($r->buku as $b)
                        <a href="{{ route('buku.show', $b->id) }}" class="group">
                            <div class="h-36 rounded-xl bg-slate-100 overflow-hidden border border-slate-200">
                                @if ($b->cover_url)
                                    <img src="{{ $b->cover_url }}" alt="{{ $b->title }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                                @else
                                    <div class="w-full h-full flex items-center justify-center p-3 text-center text-xs font-semibold text-slate-500">
                                        {{ $b->title }}
                                    </div>
                                @endif
                            </div>
                            <p class="mt-2 text-xs font-semibold text-slate-800 line-clamp-2">{{ $b->title }}</p>
                            <p class="text-[11px] text-slate-400 truncate">{{ $b->author }}</p>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-400 py-4">Belum ada buku tersedia di rak ini.</p>
            @endif
        </section>
    @empty
        <div class="bg-white border border-gray-200 rounded-xl p-10 text-center text-gray-500">
            Belum ada rak buku.
        </div>
    @endforelse
</div>
@endsection