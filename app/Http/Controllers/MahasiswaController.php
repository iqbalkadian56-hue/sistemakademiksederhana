<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MahasiswaExport;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::with('jurusan')->get();
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function create()
    {
        $jurusan = Jurusan::all();
        return view('mahasiswa.create', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nim'        => 'required|unique:mahasiswa,nim',
            'nama'       => 'required|string',
            'id_jurusan' => 'required|exists:jurusan,id'
        ]);

        Mahasiswa::create($data);

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    public function show($id)
    {
        $mahasiswa = Mahasiswa::with('jurusan')->findOrFail($id);
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $jurusan   = Jurusan::all();
        return view('mahasiswa.edit', compact('mahasiswa', 'jurusan'));
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $data = $request->validate([
            'nim'        => "required|unique:mahasiswa,nim,{$id}",
            'nama'       => 'required|string',
            'id_jurusan' => 'required|exists:jurusan,id'
        ]);

        $mahasiswa->update($data);

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil diupdate.');
    }

    public function destroy($id)
    {
        Mahasiswa::destroy($id);
        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil dihapus.');
    }

    // Export CSV
    public function exportCsv()
    {
        $fileName = 'mahasiswa.csv';
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename={$fileName}",
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'NIM', 'Nama', 'Jurusan'], ';');

            $mahasiswa = Mahasiswa::with('jurusan')->get();
            foreach ($mahasiswa as $mhs) {
                fputcsv($file, [
                    $mhs->id,
                    $mhs->nim,
                    $mhs->nama,
                    $mhs->jurusan->nama ?? '-',
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Export PDF
    public function exportPdf()
    {
        $mahasiswa = Mahasiswa::with('jurusan')->get();
        $pdf = Pdf::loadView('mahasiswa.pdf', compact('mahasiswa'));
        return $pdf->download('mahasiswa.pdf');
    }

    // Export Excel
    public function exportExcel()
    {
        return Excel::download(new MahasiswaExport, 'mahasiswa.xlsx');
    }
}