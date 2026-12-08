@extends('layout.admin')

@section('title', 'Tambah Peminjaman - Perpustakaan Cerdas')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <p class="text-sm text-slate-500">Manajemen transaksi</p>
        <h1 class="text-2xl font-bold text-slate-900">Tambah Peminjaman</h1>
        <p class="mt-1 text-sm text-slate-500">Admin dapat mencatat peminjaman anggota secara langsung.</p>
    </div>

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><p class="font-semibold">Periksa kembali data berikut:</p><ul class="mt-2 list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" action="{{ route('admin.peminjaman.store') }}" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        <div>
            <label for="user_id" class="mb-2 block text-sm font-medium text-slate-700">Anggota</label>
            <select id="user_id" name="user_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                <option value="">Pilih anggota</option>
                @foreach($anggota as $member)<option value="{{ $member->id }}" @selected(old('user_id') == $member->id)>{{ $member->name }} — {{ $member->email }}</option>@endforeach
            </select>
            @if($anggota->isEmpty())<p class="mt-1 text-xs text-amber-700">Belum ada akun anggota. Buat akun dengan role user terlebih dahulu.</p>@endif
        </div>
        <div>
            <label for="buku_id" class="mb-2 block text-sm font-medium text-slate-700">Buku</label>
            <select id="buku_id" name="buku_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                <option value="">Pilih buku yang tersedia</option>
                @foreach($buku as $book)<option value="{{ $book->id }}" @selected(old('buku_id') == $book->id)>{{ $book->title }} — stok tersedia: {{ $book->available_stock }}</option>@endforeach
            </select>
            @if($buku->isEmpty())<p class="mt-1 text-xs text-amber-700">Tidak ada buku dengan stok tersedia.</p>@endif
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label for="tanggal_pinjam" class="mb-2 block text-sm font-medium text-slate-700">Tanggal Pinjam</label><input id="tanggal_pinjam" name="tanggal_pinjam" type="date" value="{{ old('tanggal_pinjam', now()->toDateString()) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"></div>
            <div><label for="tanggal_kembali" class="mb-2 block text-sm font-medium text-slate-700">Batas Pengembalian</label><input id="tanggal_kembali" name="tanggal_kembali" type="date" value="{{ old('tanggal_kembali', now()->addDays(7)->toDateString()) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"></div>
        </div>
        <div><label for="catatan" class="mb-2 block text-sm font-medium text-slate-700">Catatan (opsional)</label><textarea id="catatan" name="catatan" rows="3" maxlength="500" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm" placeholder="Catatan tambahan...">{{ old('catatan') }}</textarea></div>
        <div class="rounded-lg bg-blue-50 px-4 py-3 text-sm text-blue-800">Setelah disimpan, status peminjaman langsung menjadi <strong>Dipinjam</strong> dan stok buku otomatis berkurang satu.</div>
        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row"><a href="{{ route('admin.peminjaman.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</a><button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700" @disabled($anggota->isEmpty() || $buku->isEmpty())>Simpan Peminjaman</button></div>
    </form>
</div>
@endsection
