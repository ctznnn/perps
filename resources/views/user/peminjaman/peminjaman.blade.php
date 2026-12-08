@extends('layout.user')

@section('title', 'Peminjaman Saya')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Riwayat Peminjaman</h1>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm mb-4">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm border-b border-gray-200">
                    <th class="px-6 py-4 font-semibold">Kode</th>
                    <th class="px-6 py-4 font-semibold">Buku</th>
                    <th class="px-6 py-4 font-semibold">Tgl Pinjam</th>
                    <th class="px-6 py-4 font-semibold">Jatuh Tempo</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($peminjaman as $pjm)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $pjm->kode_peminjaman }}</td>

                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{-- Karena menggunakan PeminjamanItem, kita looping --}}
                            @foreach ($pjm->items as $item)
                                <div class="mb-1">• {{ $item->buku->title ?? 'Buku dihapus' }}</div>
                            @endforeach
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($pjm->tanggal_pinjam)->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($pjm->tanggal_jatuh_tempo)->format('d M Y') }}</td>

                        <td class="px-6 py-4">
                            @if ($pjm->status === 'menunggu')
                                <span class="px-2.5 py-1 bg-amber-100 text-amber-700 text-xs font-medium rounded-full">Menunggu Konfirmasi</span>
                            @elseif ($pjm->status === 'dipinjam')
                                <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded-full">Sedang Dipinjam</span>
                            @elseif ($pjm->status === 'menunggu_kembali')
                                <span class="px-2.5 py-1 bg-purple-100 text-purple-700 text-xs font-medium rounded-full">Proses Pengembalian</span>
                            @elseif ($pjm->status === 'dikembalikan')
                                <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-full">Selesai</span>
                            @else
                                <span class="px-2.5 py-1 bg-red-100 text-red-700 text-xs font-medium rounded-full">Ditolak</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-right">
                            {{-- Tombol Kembalikan (Hanya muncul jika status dipinjam) --}}
                            @if ($pjm->status === 'dipinjam')
                                {{-- Mengambil item pertama, sesuaikan jika 1 peminjaman bisa banyak buku --}}
                                <form action="{{ route('kembalikan', $pjm->items->first()->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Ajukan pengembalian buku ini?');">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-amber-500 text-white text-xs font-medium rounded hover:bg-amber-600 transition">
                                        Kembalikan
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 text-xs">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada riwayat peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $peminjaman->links() }}
    </div>
</div>
@endsection
