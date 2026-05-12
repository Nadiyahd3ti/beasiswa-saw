<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kk',
        'transkrip_nilai',
        'ktp',
        'pas_foto',
        'sertifikat_prestasi',
    ];
}
