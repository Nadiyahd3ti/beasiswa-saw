<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login'); // file ini wajib ada
    }

    public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'pendaftar') {
            return redirect()->route('pendaftar.dashboard');
        } else {
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Role tidak dikenali.']);
        }
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ]);
}
}