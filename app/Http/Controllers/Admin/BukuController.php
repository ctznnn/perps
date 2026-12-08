<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Rak;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $buku = Buku::with(['kategori', 'rak'])
            ->when(
                $request->search,
                fn($q) =>
                    $q->where(
                        fn($w) =>
                            $w->where('title', 'like', "%{$request->search}%")
                                ->orWhere('author', 'like', "%{$request->search}%")
                    )
            )
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();   // ← tambahan: pertahankan query di pagination

        return view('admin.book.buku', compact('buku'));
    }

    public function create()
    {
        return view('admin.book.create', [
            'kategori' => Kategori::all(),
            'rak'      => Rak::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $data['slug']            = $this->generateUniqueSlug($data['title']);
        $data['available_stock'] = $data['stock'];
        $data['status']          = !empty($data['status']) ? $data['status'] : 'available';
        $data['is_featured']     = $request->boolean('is_featured');

        // kalau pakai upload file:
        // if ($request->hasFile('cover')) {
        //     $data['cover'] = $request->file('cover')->store('covers', 'public');
        // }

        Buku::create($data);

        return redirect()->route('book')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        return view('admin.book.edit', [
            'buku'     => $buku,
            'kategori' => Kategori::all(),
            'rak'      => Rak::all(),
        ]);
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $this->validateData($request, $buku->id);

        if (isset($data['stock'])) {
            $dipinjam = $buku->stock - $buku->available_stock;
            $data['available_stock'] = max(0, $data['stock'] - $dipinjam);
        }

        if (isset($data['title']) && $data['title'] !== $buku->title) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $buku->id);
        }

        $data['is_featured'] = $request->boolean('is_featured');

        // kalau pakai upload file:
        // if ($request->hasFile('cover')) {
        //     $data['cover'] = $request->file('cover')->store('covers', 'public');
        // }

        $buku->update($data);

        return redirect()->route('book')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        $aktif = $buku->peminjamanItems()
            ->whereIn('status', ['dipinjam', 'menunggu'])->exists();

        if ($aktif) {
            return back()->with('error', 'Buku tidak bisa dihapus karena masih dipinjam.');
        }

        $buku->delete();

        return back()->with('success', 'Buku berhasil dihapus.');
    }

    private function validateData(Request $request, $id = null): array
    {
        return $request->validate([
            'category_id'      => 'required|exists:kategori,id',
            'shelf_id'         => 'required|exists:rak,id',
            'isbn'             => 'required|string|unique:buku,isbn,' . $id,
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'publisher'        => 'required|string|max:255',
            'publication_year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'description'      => 'nullable|string',
            'cover'            => 'nullable|string',   // atau 'image|max:2048' kalau upload
            'language'         => 'nullable|string',
            'pages'            => 'nullable|integer|min:1',
            'stock'            => 'required|integer|min:0',
            'status'           => 'nullable|in:available,unavailable,archived',
            'is_featured'      => 'nullable|boolean',
        ]);
    }

    private function generateUniqueSlug(string $title, $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base . '-' . Str::random(5);

        $query = Buku::where('slug', $slug);
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        while ($query->exists()) {
            $slug = $base . '-' . Str::random(5);
        }

        return $slug;
    }
}
