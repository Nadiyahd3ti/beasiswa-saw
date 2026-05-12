<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Biodata extends Model
{
    use HasFactory;

     protected $table = 'biodatas'; // <-

    protected $fillable = [
        'user_id',
        'nim', 
        'nama_lengkap', 
        'tempat_lahir', 
        'tanggal_lahir',
        'jenis_kelamin', 
        'agama', 
        'kewarganegaraan', 
        'alamat_domisili', 
        'alamat_ktp',
        'no_telp', 
        'email', 
        'semester', 
        'nama_instansi', 
        'jurusan', 
        'ipk', 
        'tahun_lulus',
        'nama_ayah', 
        'pekerjaan_ayah', 
        'penghasilan_ayah',
        'nama_ibu', 
        'pekerjaan_ibu', 
        'penghasilan_ibu', 
        'jumlah_tanggungan',
        'no_telp_orangtua', 
        'pengalaman_organisasi', 
        'prestasi', 
        'minat_bakat',
        'tujuan_beasiswa', 
        'rencana_setelah_lulus', 
    ];
}