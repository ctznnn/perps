@extends('layout.admin')

@section('title', 'Tambah Buku')

@section('content')
<div class="p-6 max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Tambah Buku</h1>
        <a href="{{ route('book') }}"
           class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali
        </a>
    </div>

    {{-- Error --}}
    @if ($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('book.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Kolom kiri: Data Buku --}}
            <div class="lg:col-span-2">
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
                    <div class="px-5 py-4 border-b border-gray-100 font-semibold text-gray-800">
                        Data Buku
                    </div>
                    <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">

                        {{-- Kategori --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Kategori <span class="text-red-500">*</span>
                            </label>
                            <select name="category_id"
                                    class="w-full border @error('category_id') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategori as $k)
                                    <option value="{{ $k->id }}" @selected(old('category_id') == $k->id)>
                                        {{ $k->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Rak --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Rak <span class="text-red-500">*</span>
                            </label>
                            <select name="shelf_id"
                                    class="w-full border @error('shelf_id') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    required>
                                <option value="">-- Pilih Rak --</option>
                                @foreach ($rak as $r)
                                    <option value="{{ $r->id }}" @selected(old('shelf_id') == $r->id)>
                                        {{ $r->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('shelf_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Judul --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Judul <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" value="{{ old('title') }}" required
                                   class="w-full border @error('title') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Penulis --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Penulis <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="author" value="{{ old('author') }}" required
                                   class="w-full border @error('author') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('author') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Penerbit --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Penerbit <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="publisher" value="{{ old('publisher') }}" required
                                   class="w-full border @error('publisher') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('publisher') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- ISBN --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                ISBN <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="isbn" value="{{ old('isbn') }}" required
                                   class="w-full border @error('isbn') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('isbn') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Tahun --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Terbit</label>
                            <input type="number" name="publication_year" value="{{ old('publication_year') }}"
                                   min="1900" max="{{ date('Y') }}"
                                   class="w-full border @error('publication_year') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('publication_year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Bahasa --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bahasa</label>
                            <input type="text" name="language" value="{{ old('language') }}"
                                   placeholder="Indonesia, English, ..."
                                   class="w-full border @error('language') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('language') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Halaman --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Halaman</label>
                            <input type="number" name="pages" value="{{ old('pages') }}" min="1"
                                   class="w-full border @error('pages') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('pages') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <textarea name="description" rows="4"
                                      class="w-full border @error('description') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
                            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom kanan: Stok & Cover --}}
            <div class="space-y-6">

                <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
                    <div class="px-5 py-4 border-b border-gray-100 font-semibold text-gray-800">
                        Stok & Status
                    </div>
                    <div class="p-5 space-y-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Stok <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required
                                   class="w-full border @error('stock') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            <p class="text-xs text-gray-500 mt-1">Available stock akan otomatis sama dengan stok awal.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status"
                                    class="w-full border @error('status') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">-- Default (available) --</option>
                                <option value="available"   @selected(old('status') === 'available')>Available</option>
                                <option value="unavailable" @selected(old('status') === 'unavailable')>Unavailable</option>
                                <option value="archived"    @selected(old('status') === 'archived')>Archived</option>
                            </select>
                            @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <label class="flex items-center gap-3 cursor-pointer select-none">
                            <input type="checkbox" name="is_featured" value="1"
                                   @checked(old('is_featured'))
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="text-sm text-gray-700">Buku Unggulan (Featured)</span>
                        </label>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
                    <div class="px-5 py-4 border-b border-gray-100 font-semibold text-gray-800">
                        Cover
                    </div>
                    <div class="p-5">
                        <label class="block text-sm font-medium text-gray-700 mb-1">URL / Path Cover</label>
                        <input type="text" name="cover" value="{{ old('cover') }}"
                               placeholder="covers/cover.jpg"
                               class="w-full border @error('cover') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('cover') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        <p class="text-xs text-gray-500 mt-1">Sesuai validasi: cover berupa string (path/URL).</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tombol aksi --}}
        <div class="flex justify-end gap-2 mt-6">
            <a href="{{ route('book') }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2 rounded-lg transition">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Buku
            </button>
        </div>
    </form>
</div>
@endsection
