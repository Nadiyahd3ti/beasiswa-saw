<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class KelolaPendaftarController extends Controller
{
    /**
     * Menampilkan daftar pendaftar untuk admin,
     * dilengkapi fitur pencarian dan filter jalur pendaftaran.
     */
    public function index(Request $request)
    {
        // Ambil semua user dengan relasi biodata dan dokumen, role pendaftar
        $query = User::with(['biodata', 'dokumen'])
                    ->where('role', 'pendaftar');

        // Filter pencarian umum
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('jalur_pendaftaran', 'like', "%{$search}%")
                  ->orWhereHas('biodata', function ($biodata) use ($search) {
                      $biodata->where('nama_instansi', 'like', "%{$search}%")
                              ->orWhere('jurusan', 'like', "%{$search}%")
                              ->orWhere('minat_bakat', 'like', "%{$search}%")
                              ->orWhere('tujuan_beasiswa', 'like', "%{$search}%")
                              ->orWhere('prestasi', 'like', "%{$search}%")
                              ->orWhere('pengalaman_organisasi', 'like', "%{$search}%");
                  });
            });
        }

        // Filter berdasarkan jalur pendaftaran jika dipilih
        if ($request->filled('jalur')) {
            $query->where('jalur_pendaftaran', $request->jalur);
        }

        // Eksekusi query
        $pendaftar = $query->latest()->get();

        // Ambil semua jalur pendaftaran unik yang sudah digunakan oleh user
        $kuotaList = User::where('role', 'pendaftar')
                        ->whereNotNull('jalur_pendaftaran')
                        ->distinct()
                        ->pluck('jalur_pendaftaran');

        return view('admin.kelola', [
            'pendaftar' => $pendaftar,
            'kuotaList' => $kuotaList, // untuk dropdown filter
        ]);
    }

    /**
     * Verifikasi status pendaftar.
     */
    public function verifikasi($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'Terverifikasi';
        $user->save();

        return redirect()->back()->with('success', 'Pendaftar berhasil diverifikasi.');
    }

    /**
     * Hapus data pendaftar.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'Data pendaftar berhasil dihapus.');
    }

    /**
     * Tampilkan detail pendaftar.
     */
    public function show($id)
    {
        $user = User::with(['biodata', 'dokumen'])->findOrFail($id);

        return view('admin.detail_pendaftar', [
            'user' => $user,
            'biodata' => $user->biodata,
            'dokumen' => $user->dokumen
        ]);
    }
}
