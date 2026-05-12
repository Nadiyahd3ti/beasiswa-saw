<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InformasiController extends Controller
{
    // Menampilkan halaman Syarat & Ketentuan
    public function syarat()
    {
        return view('syarat');
    }

    // Tambahan jika kamu ingin halaman terpisah untuk detail Beasiswa Pendidikan
    public function beasiswa()
    {
        return view('beasiswa');
    }

    // Tambahan jika kamu ingin halaman detail Seleksi Transparan
    public function seleksi()
    {
        return view('seleksi');
    }

    // Tambahan jika kamu ingin halaman Persyaratan Lengkap
    public function persyaratan()
    {
        return view('persyaratan');
    }
}
