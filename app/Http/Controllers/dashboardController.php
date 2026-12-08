<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\PeminjamanItem;
use App\Models\Pengumuman;
use App\Models\Rak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class dashboardController extends Controller
{
    public function adminDashboard()
    {
        $totalBuku = Buku::count();
        $sedangDipinjam = PeminjamanItem::where('status', 'dipinjam')->count();
        $sudahDikembalikan = PeminjamanItem::where('status', 'dikembalikan')->count();

        $bukuDipinjam = PeminjamanItem::with(['buku', 'peminjaman.user'])
            ->where('status', 'dipinjam')
            ->latest()
            ->limit(6)
            ->get();

        $bukuDikembalikan = PeminjamanItem::with(['buku', 'peminjaman.user'])
            ->where('status', 'dikembalikan')
            ->latest()
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalBuku',
            'sedangDipinjam',
            'sudahDikembalikan',
            'bukuDipinjam',
            'bukuDikembalikan',
        ));
    }

    public function mainDashboard(Request $request)
    {
        // Data kategori
        $kategori = Kategori::withCount('buku')->get();

        // Buku tersedia
        $bukuQuery = Buku::with(['kategori', 'rak'])
            ->where('status', 'available')
            ->where('available_stock', '>', 0)
            ->when(
                $request->filled('category_id'),
                fn ($query) => $query->where('category_id', $request->input('category_id'))
            )
            ->latest();

        $buku = (clone $bukuQuery)->paginate(12)->withQueryString();
        $tersedia = (clone $bukuQuery)->limit(5)->get();

        // Pengumuman
        $pengumuman = Schema::hasTable('pengumuman')
            ? Pengumuman::latest()->limit(5)->get()
            : collect();

        // Sementara menunggu penyesuaian relasi peminjaman
        $dipinjam = collect();
        $peminjamanAktif = collect();

        return view('main.dashboard', compact(
            'kategori',
            'tersedia',
            'buku',
            'dipinjam',
            'pengumuman',
            'peminjamanAktif',
        ));
    }

    public function kategori()
    {
        $kategori = Kategori::withCount('buku')
            ->orderBy('nama')
            ->get();

        return view('main.kategori', compact('kategori'));
    }

    public function pengumuman()
    {
        $pengumuman = Pengumuman::latest()->paginate(10);

        return view('user.pengumuman.index', compact('pengumuman'));
    }

    public function rak()
    {
        $rak = Rak::with([
            'buku' => fn ($query) => $query
                ->where('status', 'available')
                ->latest(),
        ])
            ->withCount([
                'buku' => fn ($query) => $query->where('status', 'available'),
            ])
            ->orderBy('nama')
            ->get();

        return view('main.rak', compact('rak'));
    }
}
