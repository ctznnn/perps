@extends('layout.user')

@section('title', 'Peminjaman')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="mx-auto max-w-5xl px-4">
        <h1 class="text-2xl font-bold text-slate-800">Pengajuan Peminjaman</h1>

        @if (session('success'))
            <div class="mt-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white">
            @forelse ($peminjaman as $pengajuan)
                @foreach ($pengajuan->items as $item)
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 last:border-b-0">
                        <div>
                            <p class="font-semibold text-slate-800">{{ $item->buku->title ?? '-' }}</p>
                            <p class="mt-1 text-xs text-slate-500">
                                Dipinjam: {{ $pengajuan->tanggal_pinjam?->format('d/m/Y') ?? '-' }}
                                &middot; Jatuh tempo: {{ $pengajuan->tanggal_kembali?->format('d/m/Y') ?? '-' }}
                            </p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold
                            {{ $item->status === 'dipinjam' ? 'bg-blue-50 text-blue-700' :
                               ($item->status === 'dikembalikan' ? 'bg-green-50 text-green-700' :
                               ($item->status === 'ditolak' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700')) }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>
                @endforeach
            @empty
                <div class="px-5 py-10 text-center text-sm text-slate-500">
                    Belum ada pengajuan peminjaman.
                </div>
            @endforelse
        </div>

        @if ($peminjaman->hasPages())
            <div class="mt-4">{{ $peminjaman->links() }}</div>
        @endif
    </div>
</div>
@endsection