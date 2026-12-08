@extends('layout.admin')

@section('title', 'Daftar Buku')

@section('content')
<div class="p-6 max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Daftar Buku</h1>
        <a href="{{ route('book.create') }}"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Buku
        </a>
    </div>

    {{-- Alert --}}
    @if (session('success'))
        <div class="mb-4 flex items-start gap-2 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 flex items-start gap-2 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Filter --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 mb-6">
        <form method="GET" action="{{ route('book') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari judul atau penulis..."
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="md:col-span-4">
                <select name="status"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Semua Status --</option>
                    <option value="available"   @selected(request('status') === 'available')>Available</option>
                    <option value="unavailable" @selected(request('status') === 'unavailable')>Unavailable</option>
                    <option value="archived"    @selected(request('status') === 'archived')>Archived</option>
                </select>
            </div>
            <div class="md:col-span-3 flex gap-2">
                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                    Cari
                </button>
                <a href="{{ route('book') }}"
                   class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">#</th>
                        <th class="px-4 py-3 text-left font-semibold">Cover</th>
                        <th class="px-4 py-3 text-left font-semibold">Judul</th>
                        <th class="px-4 py-3 text-left font-semibold">Penulis</th>
                        <th class="px-4 py-3 text-left font-semibold">ISBN</th>
                        <th class="px-4 py-3 text-left font-semibold">Kategori</th>
                        <th class="px-4 py-3 text-left font-semibold">Rak</th>
                        <th class="px-4 py-3 text-center font-semibold">Stok</th>
                        <th class="px-4 py-3 text-center font-semibold">Tersedia</th>
                        <th class="px-4 py-3 text-center font-semibold">Status</th>
                        <th class="px-4 py-3 text-center font-semibold">Featured</th>
                        <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($buku as $item)
                        <tr class="hover:bg-gray-50 align-middle">
                            <td class="px-4 py-3 text-gray-600">
                                {{ $loop->iteration + ($buku->currentPage() - 1) * $buku->perPage() }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($item->cover_url)
                                    <img src="{{ $item->cover_url }}" alt="{{ $item->title }}"
                                         class="w-12 h-16 object-cover rounded border border-gray-200">
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-gray-800">{{ $item->title }}</div>
                                @if ($item->is_featured)
                                    <span class="inline-block mt-1 text-[10px] font-semibold bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full">
                                        Featured
                                    </span>
                                @endif
                                <div class="text-xs text-gray-500 mt-0.5">
                                    {{ $item->publisher }} · {{ $item->publication_year }}
                                </div>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $item->author }}</td>
                            <td class="px-4 py-3">
                                <code class="bg-gray-100 text-pink-600 text-xs px-2 py-0.5 rounded">{{ $item->isbn }}</code>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $item->kategori->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $item->rak->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-center text-gray-700">{{ $item->stock }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-block bg-sky-100 text-sky-800 text-xs font-semibold px-2 py-0.5 rounded-full">
                                    {{ $item->available_stock }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @php
                                    $statusClass = match($item->status) {
                                        'available'   => 'bg-green-100 text-green-800',
                                        'unavailable' => 'bg-red-100 text-red-800',
                                        'archived'    => 'bg-gray-200 text-gray-700',
                                        default       => 'bg-gray-200 text-gray-700',
                                    };
                                @endphp
                                <span class="inline-block {{ $statusClass }} text-xs font-semibold px-2 py-0.5 rounded-full">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($item->is_featured)
                                    <span class="text-yellow-500 text-lg">★</span>
                                @else
                                    <span class="text-gray-300 text-lg">☆</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('book.edit', $item->id) }}"
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-yellow-400 text-yellow-600 hover:bg-yellow-400 hover:text-white transition"
                                       title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('book.destroy', $item->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin hapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-red-400 text-red-600 hover:bg-red-500 hover:text-white transition"
                                                title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="px-4 py-10 text-center text-gray-500">
                                Belum ada data buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($buku->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 bg-gray-50">
                {{ $buku->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
