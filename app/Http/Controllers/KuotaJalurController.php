<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KuotaJalur;
use App\Models\User;

class KuotaJalurController extends Controller
{
    /**
     * Tampilkan semua data kuota jalur.
     */
    public function index()
    {
        $kuotaList = KuotaJalur::orderBy('nama_jalur')->get();
        return view('admin.kuota.index', compact('kuotaList'));
    }

    /**
     * Tampilkan form untuk menambahkan kuota jalur baru.
     */
    public function create()
    {
        // Ambil jalur pendaftaran unik dari user
        $jalurList = User::select('jalur_pendaftaran')
                        ->whereNotNull('jalur_pendaftaran')
                        ->distinct()
                        ->pluck('jalur_pendaftaran');

        return view('admin.kuota.create', compact('jalurList'));
    }

    /**
     * Simpan kuota jalur baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_jalur' => 'required|string|max:100|unique:kuota_jalurs,nama_jalur',
            'kuota' => 'required|integer|min:1'
        ]);

        KuotaJalur::create([
            'nama_jalur' => $request->nama_jalur,
            'kuota' => $request->kuota
        ]);

        return redirect()->route('admin.kuota.index')
                         ->with('success', 'Kuota jalur berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit untuk kuota jalur.
     */
    public function edit(KuotaJalur $kuota)
    {
        return view('admin.kuota.edit', compact('kuota'));
    }

    /**
     * Update data kuota jalur di database.
     */
    public function update(Request $request, KuotaJalur $kuota)
    {
        $request->validate([
            'nama_jalur' => 'required|string|max:100|unique:kuota_jalurs,nama_jalur,' . $kuota->id,
            'kuota' => 'required|integer|min:1'
        ]);

        $kuota->update([
            'nama_jalur' => $request->nama_jalur,
            'kuota' => $request->kuota
        ]);

        return redirect()->route('admin.kuota.index')
                         ->with('success', 'Kuota jalur berhasil diperbarui.');
    }

    /**
     * Hapus kuota jalur dari database.
     */
    public function destroy(KuotaJalur $kuota)
    {
        $kuota->delete();

        return redirect()->route('admin.kuota.index')
                         ->with('success', 'Kuota jalur berhasil dihapus.');
    }
}
