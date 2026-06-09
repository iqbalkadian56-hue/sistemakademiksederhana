<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MahasiswaExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Mahasiswa::with('jurusan')->get()->map(function ($mhs) {
            return [
                'ID'      => $mhs->id,
                'NIM'     => $mhs->nim,
                'Nama'    => $mhs->nama,
                'Jurusan' => $mhs->jurusan->nama ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return ['ID', 'NIM', 'Nama', 'Jurusan'];
    }
}