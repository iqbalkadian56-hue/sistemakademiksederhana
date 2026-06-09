<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::with('jurusan')->get();

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Daftar mahasiswa berhasil diambil',
            'result' => $mahasiswa
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nim' => 'required|unique:mahasiswa,nim',
            'nama' => 'required|string',
            'id_jurusan' => 'required|exists:jurusan,id'
        ]);

        $mahasiswa = Mahasiswa::create($data);

        return response()->json([
            'status' => 201,
            'success' => true,
            'message' => 'Data mahasiswa berhasil disimpan',
            'result' => $mahasiswa
        ], 201);
    }

    public function show(int $id)
    {
        $mahasiswa = Mahasiswa::with('jurusan')->find($id);

        if (!$mahasiswa) {
            return response()->json([
                'status' => 404,
                'success' => false,
                'message' => 'Data mahasiswa tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Data mahasiswa berhasil ditemukan',
            'result' => $mahasiswa
        ], 200);
    }

    public function update(Request $request, int $id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'status' => 404,
                'success' => false,
                'message' => 'Data mahasiswa tidak ditemukan'
            ], 404);
        }

        $data = $request->validate([
            'nim' => "required|unique:mahasiswa,nim,{$id}",
            'nama' => 'required|string',
            'id_jurusan' => 'required|exists:jurusan,id'
        ]);

        $mahasiswa->update($data);

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Data mahasiswa berhasil diupdate',
            'result' => $mahasiswa
        ], 200);
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'status' => 404,
                'success' => false,
                'message' => 'Data mahasiswa tidak ditemukan'
            ], 404);
        }

        $mahasiswa->delete();

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Data mahasiswa berhasil dihapus'
        ], 200);
    }
}
