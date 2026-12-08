<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BukuController extends Controller
{
    /**
     * LIST BUKU (Admin & User)
     * User hanya bisa lihat yang status = available
     */
    public function index(Request $request)
    {
        $query = Buku::with(['kategori', 'rak']);

        // Search di title & author (dibungkus closure agar tidak bocor)
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('author', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // User biasa tidak boleh lihat buku archived
        if (auth()->check() && auth()->user()->role !== 'admin') {
            $query->where('status', 'available');
        } elseif ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return response()->json(
            $query->paginate($request->per_page ?? 15)
        );
    }

    /**
     * ADMIN: Tambah buku baru
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'      => 'required|exists:kategori,id',
            'shelf_id'         => 'required|exists:rak,id',
            'isbn'             => 'required|string|unique:buku,isbn',
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'publisher'        => 'required|string|max:255',
            'publication_year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'description'      => 'nullable|string',
            'cover'            => 'nullable|string',
            'language'         => 'nullable|string',
            'pages'            => 'nullable|integer|min:1',
            'stock'            => 'required|integer|min:0',
            'status'           => 'nullable|in:available,unavailable,archived',
        ]);

        $data['slug']            = Str::slug($data['title']) . '-' . Str::random(5);
        $data['available_stock'] = $data['stock'];
        $data['status']          = $data['status'] ?? 'available';

        return response()->json(Buku::create($data), 201);
    }

    /**
     * DETAIL BUKU (Admin & User)
     */
    public function show(Buku $buku)
    {
        return response()->json(
            $buku->load(['kategori', 'rak', 'reviews.user'])
                 ->loadCount('reviews')
                 ->loadAvg('reviews', 'rating')
        );
    }

    /**
     * ADMIN: Update buku
     */
    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate([
            'category_id'      => 'sometimes|exists:kategori,id',
            'shelf_id'         => 'sometimes|exists:rak,id',
            'isbn'             => 'sometimes|string|unique:buku,isbn,' . $buku->id,
            'title'            => 'sometimes|string|max:255',
            'author'           => 'sometimes|string',
            'publisher'        => 'sometimes|string',
            'publication_year' => 'nullable|integer',
            'description'      => 'nullable|string',
            'cover'            => 'nullable|string',
            'language'         => 'nullable|string',
            'pages'            => 'nullable|integer',
            'stock'            => 'sometimes|integer|min:0',
            'available_stock'  => 'sometimes|integer|min:0',
            'status'           => 'sometimes|in:available,unavailable,archived',
        ]);

        // Sinkronisasi stok: jika stock diubah, sesuaikan available_stock
        if (isset($data['stock']) && !isset($data['available_stock'])) {
            $dipinjam = $buku->stock - $buku->available_stock;
            $data['available_stock'] = max(0, $data['stock'] - $dipinjam);
        }

        if (isset($data['title']) && $data['title'] !== $buku->title) {
            $data['slug'] = Str::slug($data['title']) . '-' . Str::random(5);
        }

        $buku->update($data);

        return response()->json($buku->fresh());
    }

    /**
     * ADMIN: Hapus buku
     */
    public function destroy(Buku $buku)
    {
        // Cegah hapus jika masih ada peminjaman aktif
        $aktif = $buku->peminjamanItems()
                      ->whereIn('status', ['dipinjam', 'menunggu'])
                      ->exists();

        if ($aktif) {
            return response()->json([
                'message' => 'Buku tidak bisa dihapus karena masih dipinjam.'
            ], 422);
        }

        $buku->delete();

        return response()->json(['message' => 'Buku berhasil dihapus']);
    }
}
