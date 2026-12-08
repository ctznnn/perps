<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\PeminjamanItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $hariIni = now()->startOfDay();

        $kpi = [
            'menunggu' => PeminjamanItem::where('status', 'menunggu')->count(),
            'aktif' => PeminjamanItem::where('status', 'dipinjam')->count(),
            'jatuh_tempo' => PeminjamanItem::where('status', 'dipinjam')
                ->whereHas('peminjaman', fn ($q) => $q->whereDate('tanggal_kembali', $hariIni))->count(),
            'terlambat' => PeminjamanItem::where('status', 'dipinjam')
                ->whereHas('peminjaman', fn ($q) => $q->whereDate('tanggal_kembali', '<', $hariIni))->count(),
        ];

        $query = PeminjamanItem::with(['buku', 'peminjaman.user']);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->whereHas('peminjaman.user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('buku', fn ($b) => $b->where('title', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            match ($request->status) {
                'menunggu' => $query->where('status', 'menunggu'),
                'aktif' => $query->where('status', 'dipinjam')->whereHas('peminjaman', fn ($p) => $p->whereDate('tanggal_kembali', '>=', $hariIni)),
                'selesai' => $query->where('status', 'dikembalikan'),
                'terlambat' => $query->where('status', 'dipinjam')->whereHas('peminjaman', fn ($p) => $p->whereDate('tanggal_kembali', '<', $hariIni)),
                'ditolak' => $query->where('status', 'ditolak'),
                default => null,
            };
        }

        if ($request->filled('dari')) {
            $query->whereHas('peminjaman', fn ($p) => $p->whereDate('tanggal_pinjam', '>=', $request->dari));
        }
        if ($request->filled('sampai')) {
            $query->whereHas('peminjaman', fn ($p) => $p->whereDate('tanggal_pinjam', '<=', $request->sampai));
        }

        $items = $query->latest('id')->paginate(10)->withQueryString();
        $notifCount = $kpi['menunggu'] + $kpi['terlambat'];

        return view('admin.peminjaman.index', compact('items', 'kpi', 'notifCount'));
    }

    public function create()
    {
        $anggota = User::where('role', 'user')->orderBy('name')->get(['id', 'name', 'email']);
        $buku = Buku::where('available_stock', '>', 0)->orderBy('title')->get(['id', 'title', 'isbn', 'available_stock']);

        return view('admin.peminjaman.create', compact('anggota', 'buku'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'buku_id' => ['required', 'integer', 'exists:buku,id'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $anggota = User::findOrFail($data['user_id']);
        if ($anggota->role !== 'user') {
            return back()->withInput()->withErrors(['user_id' => 'Pilih akun anggota, bukan admin.']);
        }

        DB::transaction(function () use ($data) {
            $buku = Buku::whereKey($data['buku_id'])->lockForUpdate()->firstOrFail();
            if ((int) $buku->available_stock < 1) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'buku_id' => 'Stok buku sudah habis. Silakan pilih buku lain.',
                ]);
            }

            $peminjaman = Peminjaman::create([
                'user_id' => $data['user_id'],
                'tanggal_pinjam' => $data['tanggal_pinjam'],
                'tanggal_kembali' => $data['tanggal_kembali'],
                'status' => 'dipinjam',
                'catatan' => $data['catatan'] ?? null,
            ]);

            PeminjamanItem::create([
                'peminjaman_id' => $peminjaman->id,
                'buku_id' => $buku->id,
                'status' => 'dipinjam',
            ]);

            $buku->decrement('available_stock');
            if ((int) $buku->available_stock <= 0) {
                $buku->update(['status' => 'unavailable']);
            }
        });

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan. Buku langsung berstatus dipinjam.');
    }

    public function show(PeminjamanItem $peminjaman)
    {
        $peminjaman->load(['buku', 'peminjaman.user']);
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function approve(PeminjamanItem $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Hanya pengajuan berstatus menunggu yang bisa disetujui.');
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update(['status' => 'dipinjam']);
            $peminjaman->peminjaman?->update(['status' => 'dipinjam']);
        });

        return back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    public function reject(Request $request, PeminjamanItem $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Hanya pengajuan berstatus menunggu yang bisa ditolak.');
        }

        $data = $request->validate(['alasan' => ['nullable', 'string', 'max:500']]);

        DB::transaction(function () use ($data, $peminjaman) {
            $peminjaman->update(['status' => 'ditolak']);
            $buku = $peminjaman->buku;
            if ($buku) {
                $buku->increment('available_stock');
                if ($buku->available_stock > 0 && $buku->status === 'unavailable') {
                    $buku->update(['status' => 'available']);
                }
            }
            $header = $peminjaman->peminjaman;
            if ($header && !empty($data['alasan'])) {
                $header->update(['catatan' => trim(($header->catatan ?? '') . "\n[Ditolak] " . $data['alasan'])]);
            }
            if ($header && !$header->items()->whereIn('status', ['menunggu', 'dipinjam'])->exists()) {
                $header->update(['status' => 'ditolak']);
            }
        });

        return back()->with('success', 'Pengajuan peminjaman berhasil ditolak.');
    }

    public function kembalikan(PeminjamanItem $peminjaman)
    {
        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Hanya buku yang sedang dipinjam yang dapat dikembalikan.');
        }

        DB::transaction(function () use ($peminjaman) {
            $header = $peminjaman->peminjaman;
            $jatuhTempo = $header?->tanggal_kembali;
            $hariTerlambat = $jatuhTempo && now()->startOfDay()->gt($jatuhTempo)
                ? (int) $jatuhTempo->diffInDays(now()->startOfDay()) : 0;

            $peminjaman->update([
                'status' => 'dikembalikan',
                'denda' => $hariTerlambat * 2000,
                'tanggal_kembali_aktual' => now()->toDateString(),
            ]);

            $buku = $peminjaman->buku;
            if ($buku) {
                $buku->increment('available_stock');
                if ($buku->available_stock > 0 && $buku->status === 'unavailable') {
                    $buku->update(['status' => 'available']);
                }
            }

            if ($header && !$header->items()->whereIn('status', ['menunggu', 'dipinjam'])->exists()) {
                $header->update(['status' => 'selesai']);
            }
        });

        return back()->with('success', 'Buku berhasil dikembalikan.');
    }

    public function denda()
    {
        $hariIni = now()->startOfDay();

        $items = PeminjamanItem::with(['buku', 'peminjaman.user'])
            ->where(function ($query) use ($hariIni) {
                $query->where('denda', '>', 0)
                    ->orWhere(function ($q) use ($hariIni) {
                        $q->where('status', 'dipinjam')
                            ->whereHas('peminjaman', fn ($p) => $p->whereDate('tanggal_kembali', '<', $hariIni));
                    });
            })
            ->latest()
            ->get();

        $items->transform(function (PeminjamanItem $item) use ($hariIni) {
            $jatuhTempo = $item->peminjaman?->tanggal_kembali;
            $hariTerlambat = $jatuhTempo && $hariIni->gt($jatuhTempo)
                ? (int) $jatuhTempo->diffInDays($hariIni)
                : 0;

            $item->hari_terlambat = $hariTerlambat;
            $item->nominal_denda = $item->status === 'dikembalikan'
                ? (int) ($item->denda ?? 0)
                : $hariTerlambat * 2000;

            return $item;
        });

        $totalDenda = $items->sum('nominal_denda');

        return view('admin.denda.denda', compact('items', 'totalDenda'));
    }
}
