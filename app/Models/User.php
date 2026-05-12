<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\StatusPendaftaran;
use App\Models\Biodata;
use App\Models\Dokumen;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Atribut yang dapat diisi (mass assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'role',
        'status',
        'jalur_pendaftaran',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Tipe data atribut yang dikastakan.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Ambil huruf pertama dari nama user (kapital).
     */
    public function getInitialAttribute(): string
    {
        return strtoupper(substr($this->name, 0, 1));
    }

    /**
     * URL default atau avatar user.
     */
    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar 
            ? asset('storage/' . $this->avatar) 
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=0D8ABC&color=fff';
    }

    /**
     * Cek apakah user adalah admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah user adalah pendaftar.
     */
    public function isPendaftar(): bool
    {
        return $this->role === 'pendaftar';
    }

    /**
     * Relasi: User memiliki satu status pendaftaran.
     */
    public function statusPendaftaran(): HasOne
    {
        return $this->hasOne(StatusPendaftaran::class, 'user_id');
    }

    /**
     * Relasi: User memiliki satu biodata.
     */
    public function biodata(): HasOne
    {
        return $this->hasOne(Biodata::class, 'user_id');
    }

    /**
     * Relasi: User memiliki satu dokumen.
     */
    public function dokumen(): HasOne
    {
        return $this->hasOne(Dokumen::class, 'user_id');
    }
}
