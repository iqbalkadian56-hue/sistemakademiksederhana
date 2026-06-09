<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $table = 'jurusan';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_jurusan',
        'akreditasi'
    ];

    // 1. Jurusan -> banyak Mahasiswa
    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'id_jurusan');
    }

    // 2. Jurusan -> banyak Matakuliah
    public function matakuliah()
    {
        return $this->hasMany(Matakuliah::class, 'id_jurusan');
    }
}