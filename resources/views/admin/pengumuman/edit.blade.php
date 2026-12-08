@extends('layout.admin')

@section('title', 'Edit Pengumuman')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <a href="{{ route('admin.pengumuman.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">&larr; Kembali ke daftar pengumuman</a>
        <h1 class="mt-3 text-2xl font-bold text-slate-900">Edit Pengumuman</h1>
        <p class="mt-1 text-sm text-slate-500">Perbarui isi pengumuman yang tampil di dashboard anggota.</p>
    </div>

    @if ($errors->any())
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pengumuman.update', $pengumuman) }}" method="POST" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <div>
            <label for="judul" class="mb-1.5 block text-sm font-medium text-slate-700">Judul</label>
            <input id="judul" name="judul" type="text" value="{{ old('judul', $pengumuman->judul) }}" maxlength="255" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
        </div>
        <div>
            <label for="isi" class="mb-1.5 block text-sm font-medium text-slate-700">Isi Pengumuman</label>
            <textarea id="isi" name="isi" rows="8" maxlength="2000" required
                      class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('isi', $pengumuman->isi) }}</textarea>
        </div>
        <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
            <a href="{{ route('admin.pengumuman.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection