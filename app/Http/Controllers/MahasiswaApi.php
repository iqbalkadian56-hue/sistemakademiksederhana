<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaApi extends Controller
{
    public function index()
    {
        $mahasiswa = MahasiswaApi::with('detail_jurusan')->get();
        if (!$mahasiswa) {
            return response()->json([
                'status'=> 404,
                'success' => false,
                    'message' => 'Data mahasiswa tidak ditemukan'
                ], 404);
        }
        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Data mahasiswa berhasil ditemukan',
            'result' => $mahasiswa
        ]);
    }
    public function show($id)
    {
        $mahasiswa = MahasiswaApi::with('detail_jurusan')->find($id);
        if (!$mahasiswa) {
            return response()->json([
                'status'=> 404,
                'success' => false,
                    'message' => 'Data mahasiswa tidak ditemukan'
                ], 404);
        }
        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Data mahasiswa berhasil ditemukan',
            'result' => $mahasiswa
        ]);
    }
    public function store(Request $request)
    {
        $mahasiswa = MahasiswaApi::create($request->all());
        
        return response()->json([
            'status' => 201,
            'success' => true,
            'message' => 'Data mahasiswa berhasil disimpan',
            'result' => $mahasiswa
        ], 201);
    }
    public function update(Request $request, $id)
    {
        $mahasiswa = MahasiswaApi::find($id);
        if (!$mahasiswa) {
            return response()->json([
                'status'=> 404,
                'success' => false,
                    'message' => 'Data mahasiswa tidak ditemukan'
                ], 404);
        }
        $mahasiswa->update($request->all());
        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Data mahasiswa berhasil diupdate',
            'result' => $mahasiswa
        ]);
    }
    public function destroy($id)
    {
        $mahasiswa = MahasiswaApi::find($id);
        if (!$mahasiswa) {
            return response()->json([
                'status'=> 404,
                'success' => false,
                    'message' => 'Data mahasiswa tidak ditemukan'
                ], 404);
        }
        $mahasiswa->delete();
        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Data mahasiswa berhasil dihapus'
        ]);
    }
}
