<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman pemilihan jalur pendaftaran
     */
    public function formPilihJalur()
    {
        return view('auth.register');
    }

    /**
     * Menyimpan jalur yang dipilih dan arahkan ke form register
     */
    public function pilihJalur($jalur)
    {
        $jalurValid = ['Aperti BUMN', 'Ikatan Dinas', 'YPBPI', 'Mitra', 'Prestasi'];
        $jalurFormatted = ucwords(strtolower(str_replace('-', ' ', $jalur)));

        if (!in_array($jalurFormatted, $jalurValid)) {
            return redirect()->route('register.jalur.form')->with('error', 'Jalur tidak valid.');
        }

        session(['jalur_pendaftaran' => $jalurFormatted]);
        return redirect()->route('register');
    }

    /**
     * Menampilkan form registrasi berdasarkan jalur yang dipilih
     */
    public function showRegistrationForm()
    {
        $jalur = session('jalur_pendaftaran', null);
        return view('auth.register', compact('jalur'));
    }

    /**
     * Menyimpan data pendaftaran
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|string|email|max:255|unique:users',
            'jalur_pendaftaran' => 'required|string|in:Aperti BUMN,Ikatan Dinas,YPBPI,Mitra,Prestasi',
            'password'          => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'jalur_pendaftaran' => $request->jalur_pendaftaran,
            'password'          => Hash::make($request->password),
            'role'              => 'pendaftar',
        ]);

        session()->forget('jalur_pendaftaran');

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}
