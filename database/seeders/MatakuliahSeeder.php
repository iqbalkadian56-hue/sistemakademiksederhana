<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MatakuliahSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Matakuliah::insert([
            [
                'kode_mk' => 'IF101',
                'nama_mk' => 'Pemrograman Web',
                'sks' => 3,
                'id_jurusan' => 1
            ],
            [
                'kode_mk' => 'IF102',
                'nama_mk' => 'Basis Data',
                'sks' => 3,
                'id_jurusan' => 2
            ]
        ]);
    }
}