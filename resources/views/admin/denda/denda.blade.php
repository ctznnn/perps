@extends('layout.admin')

@section('title', 'Denda')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Denda Keterlambatan</h1>
        <p class="mt-1 text-sm text-slate-500">Denda dihitung Rp2.000 per hari untuk setiap buku yang terlambat dikembalikan.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Denda</p>
            <p class="mt-2 text-2xl font-bold text-rose-600">Rp{{ number_format($totalDenda, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Jumlah Data</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $items->count() }}</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Anggota</th>
                        <th class="px-5 py-3.5 font-semibold">Buku</th>
                        <th class="px-5 py-3.5 font-semibold">Jatuh Tempo</th>
                        <th class="px-5 py-3.5 font-semibold">Keterlambatan</th>
                        <th class="px-5 py-3.5 font-semibold">Denda</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $item)
                        <tr class="text-sm text-slate-700">
                            <td class="px-5 py-4 font-medium text-slate-900">{{ $item->peminjaman->user->name ?? '-' }}</td>
                            <td class="px-5 py-4">{{ $item->buku->title ?? 'Buku dihapus' }}</td>
                            <td class="px-5 py-4">{{ $item->peminjaman?->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-5 py-4">{{ $item->hari_terlambat }} hari</td>
                            <td class="px-5 py-4 font-bold text-rose-600">Rp{{ number_format($item->nominal_denda, 0, ',', '.') }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $item->status === 'dikembalikan' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $item->status === 'dikembalikan' ? 'Sudah tercatat' : 'Sedang terlambat' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-sm text-slate-500">
                                Tidak ada data denda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection