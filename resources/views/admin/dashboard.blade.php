@extends('layout.admin')

@section('title', 'Dashboard - Perpustakaan Cerdas')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Dashboard Admin</h1>
        <p class="mt-1 text-sm text-slate-500">Ringkasan koleksi dan pergerakan buku perpustakaan.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Buku</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalBuku }}</p>
        </div>
        <div class="rounded-xl border border-blue-100 bg-blue-50 p-5 shadow-sm">
            <p class="text-sm text-blue-700">Sedang Dipinjam (Keluar)</p>
            <p class="mt-2 text-3xl font-bold text-blue-900">{{ $sedangDipinjam }}</p>
        </div>
        <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-5 shadow-sm">
            <p class="text-sm text-emerald-700">Sudah Dikembalikan (Masuk)</p>
            <p class="mt-2 text-3xl font-bold text-emerald-900">{{ $sudahDikembalikan }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold text-slate-900">Buku Sedang Dipinjam</h2>
                <p class="mt-1 text-xs text-slate-500">Daftar buku yang masih berada di tangan anggota.</p>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($bukuDipinjam as $item)
                    <div class="flex items-center justify-between gap-4 px-5 py-4">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $item->buku?->title ?? 'Buku tidak ditemukan' }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ $item->peminjaman?->user?->name ?? 'Anggota tidak ditemukan' }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">Keluar</span>
                            <p class="mt-1 text-[11px] text-slate-400">{{ $item->peminjaman?->tanggal_pinjam?->format('d M Y') ?? '-' }}</p>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-400">Belum ada buku yang sedang dipinjam.</p>
                @endforelse
            </div>
            <a href="{{ route('admin.peminjaman.index', ['status' => 'aktif']) }}" class="block border-t border-slate-100 px-5 py-3 text-center text-sm font-medium text-blue-600 hover:bg-slate-50">Lihat data peminjaman</a>
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold text-slate-900">Buku Sudah Dikembalikan</h2>
                <p class="mt-1 text-xs text-slate-500">Riwayat buku yang sudah kembali ke perpustakaan.</p>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($bukuDikembalikan as $item)
                    <div class="flex items-center justify-between gap-4 px-5 py-4">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $item->buku?->title ?? 'Buku tidak ditemukan' }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ $item->peminjaman?->user?->name ?? 'Anggota tidak ditemukan' }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">Masuk</span>
                            <p class="mt-1 text-[11px] text-slate-400">{{ $item->tanggal_kembali_aktual?->format('d M Y') ?? '-' }}</p>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-400">Belum ada buku yang dikembalikan.</p>
                @endforelse
            </div>
            <a href="{{ route('admin.peminjaman.index', ['status' => 'selesai']) }}" class="block border-t border-slate-100 px-5 py-3 text-center text-sm font-medium text-emerald-700 hover:bg-slate-50">Lihat riwayat pengembalian</a>
        </section>
    </div>
</div>
@endsection
