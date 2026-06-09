<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Jurusan::insert([
            [
                'nama_jurusan' => 'Teknik Informatika',
                'akreditasi' => 'A'
            ],
            [
                'nama_jurusan' => 'Sistem Informasi',
                'akreditasi' => 'B'
            ]
        ]);
    }
}