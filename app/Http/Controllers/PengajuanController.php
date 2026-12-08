<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;
use App\Models\Rak;
use App\Models\PeminjamanItem;

class PengajuanController extends Controller
{
     public function index(Request $request)
    {
        $query = Pengajuan::with(['user', 'buku']);

        if (!$request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        return response()->json($query->latest('created_at')->paginate(15));
    }
    public function indexView(Request $request)
{
    $query = Pengajuan::with(['user', 'buku']);

    // Member hanya lihat pengajuan miliknya
    if (!$request->user()->isAdmin()) {
        $query->where('user_id', $request->user()->id);
    }

    if ($request->status) {
        $query->where('status', $request->status);
    }

    $pengajuan = $query->latest('created_at')->paginate(15);
    return view('pengajuan.index', compact('pengajuan'));
}

public function createView()
{
    // Hanya buku yang tersedia
    $buku = \App\Models\Buku::where('status', 'available')
        ->where('available_stock', '>', 0)
        ->orderBy('title')
        ->get();

    return view('pengajuan.create', compact('buku'));
}

public function storeWeb(Request $request)
{
    $data = $request->validate([
        'book_id'          => 'required|exists:buku,id',
        'reservation_date' => 'required|date|after_or_equal:today',
        'expired_at'       => 'required|date|after:reservation_date',
    ]);

    // Cek apakah user sudah punya pengajuan pending untuk buku ini
    $exists = Pengajuan::where('user_id', $request->user()->id)
        ->where('book_id', $data['book_id'])
        ->whereIn('status', ['pending', 'approved'])
        ->exists();

    if ($exists) {
        return back()->with('error', 'Anda sudah mengajukan buku ini dan masih diproses.')->withInput();
    }

    $data['user_id']    = $request->user()->id;
    $data['status']     = 'pending';
    $data['created_at'] = now();

    Pengajuan::create($data);

    // Kirim notifikasi ke user
    \App\Models\Notif::create([
        'user_id'    => $request->user()->id,
        'title'      => 'Pengajuan Terkirim',
        'message'    => 'Pengajuan buku Anda sedang menunggu persetujuan admin.',
        'type'       => 'info',
        'created_at' => now(),
    ]);

    return redirect()->route('pengajuan.index')->with('success', 'Pengajuan berhasil dikirim. Menunggu persetujuan admin.');
}

public function approveWeb(Request $request, Pengajuan $pengajuan)
{
    $pengajuan->update(['status' => 'approved']);

    \App\Models\Notif::create([
        'user_id'    => $pengajuan->user_id,
        'title'      => 'Pengajuan Disetujui',
        'message'    => "Pengajuan buku '{$pengajuan->buku->title}' telah disetujui. Silakan ambil buku di perpustakaan.",
        'type'       => 'success',
        'created_at' => now(),
    ]);

    return back()->with('success', 'Pengajuan disetujui.');
}

public function rejectWeb(Request $request, Pengajuan $pengajuan)
{
    $pengajuan->update(['status' => 'rejected']);

    \App\Models\Notif::create([
        'user_id'    => $pengajuan->user_id,
        'title'      => 'Pengajuan Ditolak',
        'message'    => "Pengajuan buku '{$pengajuan->buku->title}' ditolak.",
        'type'       => 'danger',
        'created_at' => now(),
    ]);

    return back()->with('success', 'Pengajuan ditolak.');
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id' => 'required|exists:buku,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'expired_at' => 'required|date|after:reservation_date',
        ]);

        $data['user_id'] = $request->user()->id;
        $data['status'] = 'pending';
        $data['created_at'] = now();

        $pengajuan = Pengajuan::create($data);
        return response()->json($pengajuan->load('buku'), 201);
    }

    public function show(Pengajuan $pengajuan)
    {
        return response()->json($pengajuan->load(['user', 'buku']));
    }

    public function approve(Request $request, Pengajuan $pengajuan)
    {
        $pengajuan->update(['status' => 'approved']);

        NotifController::create([
            'user_id' => $pengajuan->user_id,
            'title' => 'Pengajuan Disetujui',
            'message' => "Pengajuan buku '{$pengajuan->buku->title}' telah disetujui.",
            'type' => 'success',
            'created_at' => now(),
        ]);

        return response()->json($pengajuan->fresh());
    }

    public function reject(Request $request, Pengajuan $pengajuan)
    {
        $pengajuan->update(['status' => 'rejected']);

        NotifController::create([
            'user_id' => $pengajuan->user_id,
            'title' => 'Pengajuan Ditolak',
            'message' => "Pengajuan buku '{$pengajuan->buku->title}' ditolak.",
            'type' => 'danger',
            'created_at' => now(),
        ]);

        return response()->json($pengajuan->fresh());
    }

    public function destroy(Pengajuan $pengajuan)
    {
        $pengajuan->delete();
        return response()->json(['message' => 'Pengajuan dihapus']);
    }
}
