<?php

// app/Models/Aktivitas.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aktivitas extends Model
{
    protected $fillable = ['user_id', 'kegiatan'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

