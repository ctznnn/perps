@extends('layout.admin')

@section('title', 'Peminjaman - Perpustakaan Cerdas')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm text-slate-500">Manajemen transaksi</p>
            <h1 class="text-2xl font-bold text-slate-900">Data Peminjaman</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola pengajuan, peminjaman aktif, dan pengembalian buku.</p>
        </div>
        <a href="{{ route('admin.peminjaman.create') }}" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">+ Tambah Peminjaman</a>
    </div>

    @if(session('success'))<div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>@endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([['Menunggu', $kpi['menunggu']], ['Sedang Dipinjam', $kpi['aktif']], ['Jatuh Tempo Hari Ini', $kpi['jatuh_tempo']], ['Terlambat', $kpi['terlambat']]] as [$label, $value])
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">{{ $label }}</p><p class="mt-2 text-2xl font-bold text-slate-900">{{ $value }}</p></div>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.peminjaman.index') }}" class="grid grid-cols-1 gap-3 rounded-xl border border-slate-200 bg-white p-4 md:grid-cols-5">
        <input name="search" value="{{ request('search') }}" placeholder="Cari anggota atau judul buku" class="rounded-lg border border-slate-300 px-3 py-2 text-sm md:col-span-2">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            @foreach(['menunggu'=>'Menunggu','aktif'=>'Aktif','selesai'=>'Selesai','terlambat'=>'Terlambat','ditolak'=>'Ditolak'] as $key=>$label)<option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>@endforeach
        </select>
        <input type="date" name="dari" value="{{ request('dari') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" aria-label="Dari tanggal">
        <div class="flex gap-2"><input type="date" name="sampai" value="{{ request('sampai') }}" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm" aria-label="Sampai tanggal"><button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Filter</button></div>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Anggota</th><th class="px-5 py-3">Buku</th><th class="px-5 py-3">Tanggal Pinjam</th><th class="px-5 py-3">Batas Kembali</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($items as $item)
                    <tr>
                        <td class="px-5 py-4"><p class="font-semibold text-slate-800">{{ $item->peminjaman?->user?->name ?? 'Anggota tidak ditemukan' }}</p><p class="text-xs text-slate-500">{{ $item->peminjaman?->user?->email }}</p></td>
                        <td class="px-5 py-4 text-slate-700">{{ $item->buku?->title ?? 'Buku tidak ditemukan' }}</td>
                        <td class="px-5 py-4 text-slate-600">{{ $item->peminjaman?->tanggal_pinjam?->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-5 py-4 text-slate-600">{{ $item->peminjaman?->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $item->status === 'dipinjam' ? 'bg-blue-50 text-blue-700' : ($item->status === 'dikembalikan' ? 'bg-green-50 text-green-700' : ($item->status === 'ditolak' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700')) }}">{{ ucfirst($item->status) }}</span></td>
                        <td class="px-5 py-4"><div class="flex flex-wrap items-center gap-2">
                            @if($item->status === 'menunggu')
                                <form method="POST" action="{{ route('admin.peminjaman.approve', $item->id) }}">@csrf @method('PATCH')<button class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white" onclick="return confirm('Setujui peminjaman ini?')">Setujui</button></form>
                                <form method="POST" action="{{ route('admin.peminjaman.reject', $item->id) }}">@csrf @method('PATCH')<input type="hidden" name="alasan" value="Ditolak oleh admin"><button class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white" onclick="return confirm('Tolak peminjaman ini?')">Tolak</button></form>
                            @elseif($item->status === 'dipinjam')
                                <form method="POST" action="{{ route('admin.peminjaman.kembalikan', $item->id) }}">@csrf @method('PATCH')<button class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white" onclick="return confirm('Tandai buku sudah dikembalikan?')">Kembalikan</button></form>
                            @else <span class="text-xs text-slate-400">Tidak ada aksi</span> @endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada data peminjaman.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $items->links() }}</div>
    </div>
</div>
@endsection
