@extends('layout.admin')

@section('title', 'Pengumuman')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Pengumuman</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola pengumuman yang tampil di dashboard anggota.</p>
        </div>
        <a href="{{ route('admin.pengumuman.create') }}" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
            Buat Pengumuman
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-900">Daftar Pengumuman</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">No.</th>
                        <th class="px-5 py-3.5 font-semibold">Judul</th>
                        <th class="px-5 py-3.5 font-semibold">Isi</th>
                        <th class="px-5 py-3.5 font-semibold">Tanggal dibuat</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pengumuman as $item)
                        <tr class="align-top text-sm text-slate-700">
                            <td class="whitespace-nowrap px-5 py-4">{{ $pengumuman->firstItem() + $loop->index }}</td>
                            <td class="min-w-40 px-5 py-4 font-semibold text-slate-900">{{ $item->judul }}</td>
                            <td class="max-w-xl px-5 py-4"><p class="whitespace-pre-line line-clamp-3">{{ $item->isi }}</p></td>
                            <td class="whitespace-nowrap px-5 py-4">{{ $item->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a href="{{ route('admin.pengumuman.edit', $item) }}" class="inline-flex rounded-lg border border-blue-200 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-50">Edit</a>
                                <form action="{{ route('admin.pengumuman.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ml-1 inline-flex rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada pengumuman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($pengumuman->hasPages())
        <div>{{ $pengumuman->links() }}</div>
    @endif
</div>
@endsection
