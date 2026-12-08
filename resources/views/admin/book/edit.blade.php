@extends('layout.admin')

@section('title', 'Edit Buku')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Edit Buku</h1>
        <a href="{{ route('book') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('book.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            {{-- Kolom Kiri --}}
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white"><strong>Data Buku</strong></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($kategori as $k)
                                        <option value="{{ $k->id }}"
                                            {{ old('category_id', $buku->category_id) == $k->id ? 'selected' : '' }}>
                                            {{ $k->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Rak <span class="text-danger">*</span></label>
                                <select name="shelf_id" class="form-select @error('shelf_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Rak --</option>
                                    @foreach ($rak as $r)
                                        <option value="{{ $r->id }}"
                                            {{ old('shelf_id', $buku->shelf_id) == $r->id ? 'selected' : '' }}>
                                            {{ $r->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('shelf_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Judul <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                       value="{{ old('title', $buku->title) }}" required>
                                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Penulis <span class="text-danger">*</span></label>
                                <input type="text" name="author" class="form-control @error('author') is-invalid @enderror"
                                       value="{{ old('author', $buku->author) }}" required>
                                @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Penerbit <span class="text-danger">*</span></label>
                                <input type="text" name="publisher" class="form-control @error('publisher') is-invalid @enderror"
                                       value="{{ old('publisher', $buku->publisher) }}" required>
                                @error('publisher') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">ISBN <span class="text-danger">*</span></label>
                                <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror"
                                       value="{{ old('isbn', $buku->isbn) }}" required>
                                @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tahun Terbit</label>
                                <input type="number" name="publication_year" class="form-control @error('publication_year') is-invalid @enderror"
                                       value="{{ old('publication_year', $buku->publication_year) }}"
                                       min="1900" max="{{ date('Y') }}">
                                @error('publication_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Bahasa</label>
                                <input type="text" name="language" class="form-control @error('language') is-invalid @enderror"
                                       value="{{ old('language', $buku->language) }}">
                                @error('language') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Jumlah Halaman</label>
                                <input type="number" name="pages" class="form-control @error('pages') is-invalid @enderror"
                                       value="{{ old('pages', $buku->pages) }}" min="1">
                                @error('pages') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" rows="4"
                                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $buku->description) }}</textarea>
                                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan --}}
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white"><strong>Stok & Status</strong></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
                                   value="{{ old('stock', $buku->stock) }}" min="0" required>
                            @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-muted">
                                Stok tersedia saat ini: <strong>{{ $buku->available_stock }}</strong>.
                                Available stock akan disesuaikan otomatis.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="">-- Default (available) --</option>
                                <option value="available"   {{ old('status', $buku->status) === 'available' ? 'selected' : '' }}>Available</option>
                                <option value="unavailable" {{ old('status', $buku->status) === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                                <option value="archived"    {{ old('status', $buku->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured"
                                   value="1" {{ old('is_featured', $buku->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">Buku Unggulan (Featured)</label>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white"><strong>Cover</strong></div>
                    <div class="card-body">
                        @if ($buku->cover_url)
                            <div class="mb-2 text-center">
                                <img src="{{ $buku->cover_url }}"
                                     alt="{{ $buku->title }}" class="img-thumbnail" style="max-height:160px;">
                            </div>
                        @endif
                        <label class="form-label">URL / Path Cover</label>
                        <input type="text" name="cover" class="form-control @error('cover') is-invalid @enderror"
                               value="{{ old('cover', $buku->cover) }}" placeholder="covers/cover.jpg">
                        @error('cover') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="small text-muted">
                            <div><strong>Slug:</strong> {{ $buku->slug }}</div>
                            <div><strong>Dibuat:</strong> {{ $buku->created_at?->format('d M Y H:i') }}</div>
                            <div><strong>Diperbarui:</strong> {{ $buku->updated_at?->format('d M Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('book') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Buku
            </button>
        </div>
    </form>
</div>
@endsection
