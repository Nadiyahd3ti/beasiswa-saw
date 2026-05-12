<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KuotaJalur extends Model
{
    protected $table = 'kuota_jalurs'; // Sesuaikan jika nama tabel di database berbeda
    protected $fillable = ['nama_jalur', 'kuota'];
    public $timestamps = false;

    /**
     * Optional: accessor agar nama jalur ditampilkan kapitalisasi awal
     */
    public function getNamaJalurFormattedAttribute()
    {
        return ucwords(strtolower($this->nama_jalur));
    }
}
