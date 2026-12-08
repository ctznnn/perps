<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $buku = Buku::with(['kategori', 'rak'])
            ->where('status', 'available')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                });
            })
            ->when(
                $request->filled('category_id'),
                fn ($query) => $query->where('category_id', $request->category_id)
            )
            ->when(
                $request->filled('kategori'),
                fn ($query) => $query->whereHas(
                    'kategori',
                    fn ($category) => $category->where('slug', $request->kategori)
                )
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('main.dashboard', ['buku' => $buku]);
    }
    public function show(Buku $buku)
    {
        // sembunyikan buku yang tidak tersedia (opsional)
        abort_if($buku->status === 'archived', 404);

        $buku->load(['kategori', 'rak']);

        // buku terkait (kategori sama, exclude diri sendiri)
        $terkait = Buku::where('category_id', $buku->category_id)
            ->where('id', '!=', $buku->id)
            ->where('status', 'available')
            ->latest()
            ->limit(4)
            ->get();

        return view('user.buku', compact('buku', 'terkait'));
    }
}
