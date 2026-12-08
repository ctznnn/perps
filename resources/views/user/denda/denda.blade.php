@extends('layout.user')

@section('title', 'Denda')

@section('content')
<div class="min-h-screen bg-slate-50 py-8">
    <div class="mx-auto max-w-5xl px-4">
        <h1 class="text-2xl font-bold text-slate-800">Denda Peminjaman</h1>
        <p class="mt-1 text-sm text-slate-500">Denda keterlambatan sebesar Rp2.000 per hari.</p>

        <div class="mt-6 rounded-2xl border border-rose-100 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total denda</p>
            <p class="mt-1 text-3xl font-bold text-rose-600">
                Rp{{ number_format($totalDenda, 0, ',', '.') }}
            </p>
        </div>

        <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @forelse ($items as $item)
                <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 last:border-b-0 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-semibold text-slate-800">{{ $item->buku->title ?? 'Buku dihapus' }}</p>
                        <p class="mt-1 text-xs text-slate-500">
                            Jatuh tempo: {{ $item->peminjaman?->tanggal_kembali?->format('d/m/Y') ?? '-' }}
                            &middot; Terlambat {{ $item->hari_terlambat }} hari
                        </p>
                    </div>

                    <div class="flex items-center justify-between gap-4 sm:justify-end">
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $item->status === 'dikembalikan' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                            {{ $item->status === 'dikembalikan' ? 'Sudah tercatat' : 'Sedang berjalan' }}
                        </span>
                        <p class="min-w-28 text-right text-base font-bold text-rose-600">
                            Rp{{ number_format($item->nominal_denda, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="px-5 py-12 text-center">
                    <p class="font-semibold text-slate-700">Tidak ada denda</p>
                    <p class="mt-1 text-sm text-slate-500">Anda belum memiliki denda keterlambatan.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection