<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriteria'; // ⬅️ Ini WAJIB agar Laravel pakai nama tabel yang benar

    protected $fillable = ['nama_kriteria', 'atribut', 'bobot'];
}
