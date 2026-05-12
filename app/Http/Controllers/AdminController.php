<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Biodata;
use App\Models\Dokumen;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class AdminController extends Controller
{
    public function showLoginForm()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        if ($request->username === 'admin' && $request->password === 'admin123') {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.dashboard');
        }

        return redirect()->back()->with('error', 'Login gagal!');
    }

    public function logout()
    {
        session()->forget('admin_logged_in');
        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function kelolaPendaftar()
    {
        $pendaftar = User::where('role', 'pendaftar')->get();
        return view('admin.kelola_pendaftar', compact('pendaftar'));
    }

    public function showDetail($id)
    {
        $user = User::findOrFail($id);
        $biodata = Biodata::where('user_id', $id)->first();
        $dokumen = Dokumen::where('user_id', $id)->first();

        return view('admin.pendaftar_detail', compact('user', 'biodata', 'dokumen'));
    }

    public function hitungSAW($id)
{
    $user = User::findOrFail($id);
    $biodata = Biodata::where('user_id', $id)->first();

    if (!$biodata) {
        return back()->with('error', 'Data biodata tidak ditemukan');
    }

    $kriteria = DB::table('kriteria')->get();

    if ($kriteria->isEmpty()) {
        return back()->with('error', 'Data kriteria belum tersedia');
    }

    $data_nilai = [];
    $atribut = [];
    $bobot = [];

    foreach ($kriteria as $k) {
        $field = $k->nama;

        if (!isset($biodata->$field)) {
            return back()->with('error', "Kolom {$field} tidak ditemukan di tabel biodata");
        }

        $data_nilai[] = floatval($biodata->$field);
        $atribut[] = $k->atribut;
        $bobot[] = floatval($k->bobot);
    }

    Storage::put('saw_input.json', json_encode([
        'data' => [$data_nilai],
        'atribut' => $atribut,
        'bobot' => $bobot
    ]));

    $process = new \Symfony\Component\Process\Process(['python3', base_path('saw.py')]);
    $process->run();

    if (!$process->isSuccessful()) {
        throw new \Symfony\Component\Process\Exception\ProcessFailedException($process);
    }

    $output = $process->getOutput();
    $hasil = json_decode($output, true);
    $skor = $hasil[0] ?? 0;

    // Kirim ke view
    return view('admin.hasil_saw', [
        'user' => $user,
        'skor' => $skor
    ]);
}
}