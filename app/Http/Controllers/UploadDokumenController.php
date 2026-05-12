<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UploadDokumenController extends Controller
{
    /**
     * Menampilkan halaman ringkasan dokumen
     */
    public function index()
    {
        $dokumen = Dokumen::where('user_id', Auth::id())->first();
        return view('pendaftar.dokumen.index', compact('dokumen'));
    }

    /**
     * Menampilkan form upload dokumen baru
     */
    public function create()
    {
        return view('pendaftar.dokumen.create');
    }

    /**
     * Menyimpan dokumen (buat baru atau update jika sudah ada)
     */
    public function store(Request $request)
    {
        $request->validate([
            'kk' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'transkrip_nilai' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'ktp' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'pas_foto' => 'required|image|mimes:jpg,jpeg,png|max:1024',
            'sertifikat_prestasi.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $data = ['user_id' => Auth::id()];

        // Dokumen tunggal
        foreach (['kk', 'transkrip_nilai', 'ktp', 'pas_foto'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store("dokumen/$field", 'public');
            }
        }

        // Dokumen multiple: sertifikat prestasi
        if ($request->hasFile('sertifikat_prestasi')) {
            $sertifikatPaths = [];
            foreach ($request->file('sertifikat_prestasi') as $file) {
                $sertifikatPaths[] = $file->store("dokumen/sertifikat_prestasi", 'public');
            }
            $data['sertifikat_prestasi'] = json_encode($sertifikatPaths);
        }

        Dokumen::updateOrCreate(
            ['user_id' => Auth::id()],
            $data
        );

        return redirect()->route('pendaftar.dokumen')->with('success', 'Dokumen berhasil disimpan.');
    }

    /**
     * Menampilkan form edit dokumen
     */
    public function edit()
    {
        $dokumen = Dokumen::where('user_id', Auth::id())->firstOrFail();
        return view('pendaftar.dokumen.edit', compact('dokumen'));
    }

    /**
     * Memperbarui dokumen yang sudah ada
     */
    public function update(Request $request)
    {
        $dokumen = Dokumen::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'kk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'transkrip_nilai' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'ktp' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'pas_foto' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
            'sertifikat_prestasi.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $updateData = [];

        // Dokumen tunggal
        foreach (['kk', 'transkrip_nilai', 'ktp', 'pas_foto'] as $field) {
            if ($request->hasFile($field)) {
                // Hapus file lama jika ada
                if ($dokumen->$field && Storage::disk('public')->exists($dokumen->$field)) {
                    Storage::disk('public')->delete($dokumen->$field);
                }

                $updateData[$field] = $request->file($field)->store("dokumen/$field", 'public');
            }
        }

        // Dokumen multiple: sertifikat prestasi
        if ($request->hasFile('sertifikat_prestasi')) {
            // Hapus semua file lama
            if ($dokumen->sertifikat_prestasi) {
                $oldFiles = json_decode($dokumen->sertifikat_prestasi, true);
                if (is_array($oldFiles)) {
                    foreach ($oldFiles as $file) {
                        if (Storage::disk('public')->exists($file)) {
                            Storage::disk('public')->delete($file);
                        }
                    }
                }
            }

            $sertifikatPaths = [];
            foreach ($request->file('sertifikat_prestasi') as $file) {
                $sertifikatPaths[] = $file->store("dokumen/sertifikat_prestasi", 'public');
            }

            $updateData['sertifikat_prestasi'] = json_encode($sertifikatPaths);
        }

        $dokumen->update($updateData);

        return redirect()->route('pendaftar.dokumen')->with('success', 'Dokumen berhasil diperbarui.');
    }
}
