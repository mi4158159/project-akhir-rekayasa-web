<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    // read (baca data)
    public function index()
    {
        $data = Kelas::all();
        return response()->json($data, 200);
    }

    // create (tambah data)
    public function store(Request $request)
    {
        $validasi = $request->validate([
            'nama_kelas' => 'required',
            'wali_kelas' => 'required'
        ]);

        $kelas = Kelas::create($validasi);

        return response()->json([
            'message' => 'sukses tambah kelas',
            'data' => $kelas
        ], 201);
    }

    // update (edit data)
    public function update(Request $request, $id)
    {
        $kelas = Kelas::find($id);

        if (!$kelas) {
            return response()->json(['message' => 'data tidak ditemukan'], 404);
        }

        $kelas->update($request->all());

        return response()->json([
            'message' => 'sukses update kelas',
            'data' => $kelas
        ], 200);
    }

    // delete (hapus data)
    public function destroy($id)
    {
        $kelas = Kelas::find($id);

        if (!$kelas) {
            return response()->json(['message' => 'data tidak ditemukan'], 404);
        }

        $kelas->delete();

        return response()->json(['message' => 'sukses hapus kelas'], 200);
    }
}