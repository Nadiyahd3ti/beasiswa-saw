<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Biodata;
use App\Models\Dokumen;
use App\Models\StatusPendaftaran;

class AdminPendaftarController extends Controller
{
    /**
     * Menampilkan daftar semua pendaftar.
     */
    public function index()
    {
        $pendaftar = User::where('role', 'pendaftar')->get();
        return view('admin.pendaftar.index', compact('pendaftar'));
    }

    /**
     * Menampilkan detail lengkap dari pendaftar.
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        $biodata = Biodata::where('user_id', $id)->first();
        $dokumen = Dokumen::where('user_id', $id)->first();
        $status = StatusPendaftaran::where('user_id', $id)->first();

        return view('admin.pendaftar.detail', compact('user', 'biodata', 'dokumen', 'status'));
    }

    /**
     * Memverifikasi pendaftar dan memperbarui statusnya.
     */
    public function verifikasi($id)
    {
        $user = User::findOrFail($id);

        // Update status verifikasi di tabel users
        $user->status = 'Terverifikasi';
        $user->save();

        // Update atau buat status di tabel status_pendaftaran
        StatusPendaftaran::updateOrCreate(
            ['user_id' => $user->id],
            ['status' => 'Diterima']
        );

        return redirect()->back()->with('success', 'Pendaftar berhasil diverifikasi.');
    }

    /**
     * Menghapus pendaftar dan semua relasi data terkait.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Pastikan relasi didefinisikan di model User (with biodata, dokumen, statusPendaftaran)
        if ($user->biodata) {
            $user->biodata->delete();
        }

        if ($user->dokumen) {
            $user->dokumen->delete();
        }

        if ($user->statusPendaftaran) {
            $user->statusPendaftaran->delete();
        }

        $user->delete();

        return redirect()->back()->with('success', 'Pendaftar berhasil dihapus.');
    }
}
