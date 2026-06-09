<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Mahasiswa::insert([
            [
                'nim' => '101',
                'nama' => 'Iqbal',
                'id_jurusan' => 1
            ],
            [
                'nim' => '102',
                'nama' => 'Budi',
                'id_jurusan' => 2
            ]
        ]);
    }
}