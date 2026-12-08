@extends('layout.admin')

@section('title', 'Anggota')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Daftar Anggota</h1>
        <p class="mt-1 text-sm text-slate-500">Kelola dan lihat semua akun anggota perpustakaan.</p>
    </div>

    <form method="GET" action="{{ route('admin.anggota.index') }}" class="flex gap-3 rounded-xl border border-slate-200 bg-white p-4">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email anggota"
               class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Cari</button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Nama</th>
                        <th class="px-5 py-3.5 font-semibold">Email</th>
                        <th class="px-5 py-3.5 font-semibold">Terdaftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($anggota as $member)
                        <tr class="text-sm text-slate-700">
                            <td class="px-5 py-4 font-semibold text-slate-900">{{ $member->name }}</td>
                            <td class="px-5 py-4">{{ $member->email }}</td>
                            <td class="px-5 py-4">{{ $member->created_at?->format('d/m/Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada anggota.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($anggota->hasPages())
        <div>{{ $anggota->links() }}</div>
    @endif
</div>
@endsection
