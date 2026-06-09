<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusan = Jurusan::all();
        return view('jurusan.index', compact('jurusan'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        Jurusan::create([
            'nama_jurusan' => $request->nama_jurusan,
            'akreditasi' => $request->akreditasi
        ]);

        return redirect('/jurusan');
    }

    public function edit($id)
    {
        $jurusan = Jurusan::find($id);
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::find($id);
        $jurusan->update([
            'nama_jurusan' => $request->nama_jurusan,
            'akreditasi' => $request->akreditasi
        ]);

        return redirect('/jurusan');
    }

    public function destroy($id)
    {
        Jurusan::destroy($id);
        return redirect('/jurusan');
    }
}