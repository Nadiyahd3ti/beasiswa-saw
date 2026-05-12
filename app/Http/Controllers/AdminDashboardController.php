<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\StatusPendaftaran;
use App\Models\Aktivitas;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Total semua user dengan role pendaftar
        $totalPendaftar = User::where('role', 'pendaftar')->count();

        // Total pendaftar dengan status 'Diterima' (alias Lolos)
        $lolosSeleksi = StatusPendaftaran::where('status', 'Diterima')->count();

        // Total pendaftar yang belum diverifikasi (alias 'Diproses')
        $belumVerifikasi = StatusPendaftaran::where('status', 'Diproses')->count();

        // Ambil 10 aktivitas terbaru pendaftar
        $aktivitasTerbaru = Aktivitas::with('user')
                                    ->whereHas('user', function ($query) {
                                        $query->where('role', 'pendaftar');
                                    })
                                    ->latest()
                                    ->take(10)
                                    ->get();

        return view('admin.dashboard', compact(
            'totalPendaftar',
            'lolosSeleksi',
            'belumVerifikasi',
            'aktivitasTerbaru'
        ));
    }
}
