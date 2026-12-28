<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;

class DokterApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Data dokter berhasil ditampilkan',
            'data' => Dokter::all()
        ], 200);
    }

    public function show($id)
    {
        $dokter = Dokter::find($id);

        if (!$dokter) {
            return response()->json([
                'message' => 'Data dokter tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Detail dokter berhasil ditampilkan',
            'data' => $dokter
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_dokter' => 'required|string|max:255',
            'spesialisasi' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:255',
        ]);

        $dokter = Dokter::create($data);

        return response()->json([
            'message' => 'Data dokter berhasil ditambahkan',
            'data' => $dokter
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $dokter = Dokter::find($id);

        if (!$dokter) {
            return response()->json([
                'message' => 'Data dokter tidak ditemukan'
            ], 404);
        }

        $data = $request->validate([
            'nama_dokter' => 'required|string|max:255',
            'spesialisasi' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:255',
        ]);

        $dokter->update($data);

        return response()->json([
            'message' => 'Data dokter berhasil diperbarui',
            'data' => $dokter
        ], 200);
    }

    public function destroy($id)
    {
        $dokter = Dokter::find($id);

        if (!$dokter) {
            return response()->json([
                'message' => 'Data dokter tidak ditemukan'
            ], 404);
        }

        $dokter->delete();

        return response()->json([
            'message' => 'Data dokter berhasil dihapus'
        ], 200);
    }
}
