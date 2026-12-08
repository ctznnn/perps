@extends('layout.user')

@section('title', 'Kategori Buku')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Kategori Buku</h1>
        <p class="mt-1 text-sm text-slate-500">Pilih kategori untuk melihat koleksi bukunya.</p>
    </div>

    @if ($kategori->isNotEmpty())
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($kategori as $item)
                <a href="{{ route('main.buku', ['category_id' => $item->id]) }}"
                   class="rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-blue-200 hover:shadow-sm">
                    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path d="M4 5.5A2.5 2.5 0 016.5 3H20v17H6.5A2.5 2.5 0 014 17.5v-12zM4 5.5v12M8 7h8m-8 4h8m-8 4h5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h2 class="text-sm font-bold text-slate-800">{{ $item->name }}</h2>
                    @if ($item->description)
                        <p class="mt-1 line-clamp-2 text-xs text-slate-500">{{ $item->description }}</p>
                    @endif
                    <p class="mt-3 text-xs font-medium text-blue-600">{{ $item->buku_count }} buku</p>
                </a>
            @endforeach
        </div>
    @else
        <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center text-sm text-slate-500">
            Belum ada kategori buku.
        </div>
    @endif
</div>
@endsection