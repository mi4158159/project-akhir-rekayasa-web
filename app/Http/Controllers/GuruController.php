<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        return response()->json(Guru::all(), 200);
    }

    public function store(Request $request)
    {
        $validasi = $request->validate([
            'nip' => 'required|unique:gurus',
            'nama_guru' => 'required',
            'mapel' => 'required'
        ]);

        $guru = Guru::create($validasi);

        return response()->json(['message' => 'sukses tambah guru', 'data' => $guru], 201);
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::find($id);
        if (!$guru) return response()->json(['message' => 'data tidak ditemukan'], 404);

        $guru->update($request->all());

        return response()->json(['message' => 'sukses update guru', 'data' => $guru], 200);
    }

    public function destroy($id)
    {
        $guru = Guru::find($id);
        if (!$guru) return response()->json(['message' => 'data tidak ditemukan'], 404);

        $guru->delete();

        return response()->json(['message' => 'sukses hapus guru'], 200);
    }
}