<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        // kita pake 'with' biar data kelasnya ikut muncul
        return response()->json(Siswa::with('kelas')->get(), 200);
    }

    public function store(Request $request)
    {
        $validasi = $request->validate([
            'nis' => 'required|unique:siswas',
            'nama_siswa' => 'required',
            'alamat' => 'required',
            'kelas_id' => 'required'
        ]);

        $siswa = Siswa::create($validasi);

        return response()->json(['message' => 'sukses tambah siswa', 'data' => $siswa], 201);
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::find($id);
        if (!$siswa) return response()->json(['message' => 'data tidak ditemukan'], 404);

        $siswa->update($request->all());

        return response()->json(['message' => 'sukses update siswa', 'data' => $siswa], 200);
    }

    public function destroy($id)
    {
        $siswa = Siswa::find($id);
        if (!$siswa) return response()->json(['message' => 'data tidak ditemukan'], 404);

        $siswa->delete();

        return response()->json(['message' => 'sukses hapus siswa'], 200);
    }
}