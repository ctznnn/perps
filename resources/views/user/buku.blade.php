@extends('layout.user')

@section('title', 'Daftar Buku')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4">

        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Buku</h1>
            <p class="text-sm text-gray-500 mt-1">Pilih buku yang ingin kamu pinjam.</p>
        </div>

        {{-- Alert --}}
        @if (session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if (isset($buku) && $buku instanceof \App\Models\Buku)
            <div class="bg-white border border-gray-200 rounded-xl p-6 flex flex-col sm:flex-row gap-6">
                <div class="w-40 h-56 shrink-0 mx-auto sm:mx-0 rounded-xl bg-slate-100 overflow-hidden border border-slate-200">
                    @if ($buku->cover_url)
                        <img src="{{ $buku->cover_url }}" alt="{{ $buku->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center p-4 text-center text-sm font-semibold text-slate-500">
                            {{ $buku->title }}
                        </div>
                    @endif
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-800">{{ $buku->title }}</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ $buku->author }}</p>
                    <p class="mt-4 text-sm text-slate-700">Kategori: {{ $buku->kategori->name ?? '-' }}</p>
                    <p class="mt-1 text-sm text-slate-700">Rak: {{ $buku->rak->name ?? '-' }}</p>
                    @if ($buku->rak)
                        <p class="mt-1 text-xs text-slate-500">{{ $buku->rak->lokasi ?? '-' }}</p>
                    @endif
                    <p class="mt-1 text-sm text-sky-700">Stok tersedia: {{ $buku->available_stock }}</p>
                </div>
            </div>
        @else
            <div class="bg-white border border-gray-200 rounded-xl p-10 text-center text-gray-500">
                Belum ada buku.
            </div>
        @endif
    </div>
</div>
@endsection
