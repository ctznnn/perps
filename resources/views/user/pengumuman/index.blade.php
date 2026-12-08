@extends('layout.user')

@section('title', 'Pengumuman')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Pengumuman</h1>
        <p class="mt-1 text-sm text-slate-500">Informasi terbaru dari perpustakaan.</p>
    </div>

    <div class="space-y-4">
        @forelse ($pengumuman as $item)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">{{ $item->judul }}</h2>
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $item->isi }}</p>
                <p class="mt-4 text-xs text-slate-400">{{ $item->created_at?->format('d/m/Y H:i') ?? '-' }}</p>
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white px-5 py-12 text-center">
                <p class="font-semibold text-slate-700">Belum ada pengumuman</p>
                <p class="mt-1 text-sm text-slate-500">Pengumuman baru akan tampil di halaman ini.</p>
            </div>
        @endforelse
    </div>

    @if ($pengumuman->hasPages())
        <div>{{ $pengumuman->links() }}</div>
    @endif
</div>
@endsection