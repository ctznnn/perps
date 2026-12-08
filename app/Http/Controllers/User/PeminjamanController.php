<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\PeminjamanItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Daftar peminjaman milik user (route: main.pengajuan)
     */
    public function index()
    {
        $peminjaman = Peminjaman::with(['items.buku'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('main.pengajuan', compact('peminjaman'));
    }

    /**
     * Simpan pengajuan pinjam (route: pinjam)
     * Body: buku_id, durasi, catatan
     */
    public function pinjam(Request $request)
    {
        $data = $request->validate([
            'buku_id' => 'required|exists:buku,id',
            'tanggal_kembali' => 'required|date|after_or_equal:today',
            'catatan' => 'nullable|string|max:500',
        ]);

        $tanggalPinjam = now()->toDateString();
        $tanggalKembaliMax = (new \DateTimeImmutable($tanggalPinjam))
            ->modify('+30 days')
            ->format('Y-m-d');

        if ($data['tanggal_kembali'] > $tanggalKembaliMax) {
            return back()->withInput()->with(
                'error',
                'Tanggal pengembalian maksimal 30 hari dari hari ini.'
            );
        }

        $buku = Buku::findOrFail($data['buku_id']);

        // Cek ketersediaan
        if ($buku->status !== 'available' || $buku->available_stock < 1) {
            return back()->with('error', "Buku \"{$buku->title}\" tidak tersedia.");
        }

        // Cek duplikat: user sudah punya pengajuan aktif untuk buku ini?
        $sudahAda = PeminjamanItem::where('buku_id', $buku->id)
            ->whereHas('peminjaman', function ($q) {
                $q->where('user_id', Auth::id())
                  ->whereIn('status', ['menunggu', 'dipinjam', 'menunggu_kembali']);
            })
            ->exists();

        if ($sudahAda) {
            return back()->with('error', 'Kamu sudah memiliki pengajuan aktif untuk buku ini.');
        }

        DB::transaction(function () use ($data, $buku, $tanggalPinjam) {
            $peminjaman = Peminjaman::create([
                'user_id'             => Auth::id(),
                'tanggal_pinjam'      => $tanggalPinjam,
                'tanggal_kembali'     => $data['tanggal_kembali'],
                'status'              => 'menunggu',
                'catatan'             => $data['catatan'] ?? null,
            ]);

            PeminjamanItem::create([
                'peminjaman_id' => $peminjaman->id,
                'buku_id'       => $buku->id,
                'status'        => 'menunggu',
            ]);
        });

        return redirect()->route('main.pengajuan')
            ->with('success', 'Pengajuan pinjam terkirim. Tunggu konfirmasi admin.');
    }

    /**
     * User ajukan pengembalian (route: kembalikan)
     * Parameter: {item} = PeminjamanItem
     */
    public function kembalikan(PeminjamanItem $item)
    {
        $peminjaman = $item->peminjaman;

        // Pastikan item milik user yang login
        abort_if($peminjaman->user_id !== Auth::id(), 403);

        // Hanya boleh ajukan kembali jika status 'dipinjam'
        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Status peminjaman tidak memungkinkan pengembalian.');
        }

        $peminjaman->update(['status' => 'menunggu_kembali']);

        return back()->with('success', 'Pengajuan pengembalian terkirim. Tunggu konfirmasi admin.');
    }
}
