<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    protected $table = 'matakuliah';
    protected $primaryKey = 'id';

    protected $fillable = [
        'kode_mk',
        'nama_mk',
        'sks',
        'id_jurusan'
    ];

    // 4. Matakuliah -> milik satu Jurusan
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'id_jurusan');
    }
}