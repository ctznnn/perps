<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notif;

class NotifController extends Controller
{
    public function index(Request $request)
    {
        $query = Notif::where('user_id', $request->user()->id);

        if ($request->unread) {
            $query->where('is_read', false);
        }

        return response()->json($query->latest('created_at')->paginate(20));
    }

    public function markAsRead(Notif $notif)
    {
        $notif->update(['is_read' => true]);
        return response()->json($notif);
    }

    public function markAllRead(Request $request)
    {
        Notif::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['message' => 'Semua notifikasi ditandai terbaca']);
    }

    public function destroy(Notif $notif)
    {
        $notif->delete();
        return response()->json(['message' => 'Notifikasi dihapus']);
    }
}
