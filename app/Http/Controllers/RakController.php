<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Rak;
use App\Models\Pengajuan;
use App\Models\PeminjamanItem;
use Illuminate\Http\Request;

class RakController extends Controller
{
    public function index()
    {
        return response()->json(Rak::withCount('buku')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'kode' => 'required|string|max:255|unique:raks,code',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);
        $data['created_at'] = now();

        return response()->json(Rak::create($data), 201);
    }

    public function show(Rak $rak)
    {
        return response()->json($rak->load('buku'));
    }

    public function update(Request $request, Rak $rak)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'location' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $rak->update($data);

        return response()->json($rak);
    }

    public function destroy(Rak $rak)
    {
        $rak->delete();

        return response()->json(['message' => 'Rak dihapus']);
    }
}
