<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Biodata;
use App\Models\Dokumen;
use App\Models\StatusPendaftaran;

class PendaftarController extends Controller
{
    public function index()
    {
        if (!Auth::check() || Auth::user()->role !== 'pendaftar') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses sebagai pendaftar.');
        }

        $userId = Auth::id();
        $biodata = Biodata::where('user_id', $userId)->first();
        $dokumen = Dokumen::where('user_id', $userId)->first();
        $status = StatusPendaftaran::firstOrCreate(['user_id' => $userId]);

        return view('pendaftar.dashboard', compact('biodata', 'dokumen', 'status'));
    }

    public function editBiodata()
    {
        $biodata = Biodata::firstOrNew(['user_id' => Auth::id()]);
        return view('pendaftar.edit_biodata', compact('biodata'));
    }

    public function updateBiodata(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Pria,Wanita',
            'agama' => 'required|string',
            'kewarganegaraan' => 'required|string',
            'alamat_domisili' => 'required|string',
            'alamat_ktp' => 'required|string',
            'no_telp' => 'required|string|max:15',
            'email' => 'required|email|max:255',
            'pendidikan_terakhir' => 'required|string',
            'nama_instansi' => 'required|string',
            'jurusan' => 'required|string',
            'ipk' => 'required|numeric|min:0|max:4',
            'tahun_lulus' => 'required|integer|min:1900|max:2100',
            'nama_ayah' => 'required|string',
            'pekerjaan_ayah' => 'required|string',
            'penghasilan_ayah' => 'required|numeric|min:0',
            'nama_ibu' => 'required|string',
            'pekerjaan_ibu' => 'required|string',
            'penghasilan_ibu' => 'required|numeric|min:0',
            'jumlah_tanggungan' => 'required|integer|min:0',
            'kontak_darurat' => 'required|string|max:15',
            'pengalaman_organisasi' => 'nullable|string',
            'prestasi' => 'required|numeric|min:0',
            'minat_bakat' => 'nullable|string',
            'tujuan_beasiswa' => 'required|string',
            'rencana_setelah_lulus' => 'required|string',
            'pernyataan_komitmen' => 'required|string',
        ]);

        $biodata = Biodata::updateOrCreate(
            ['user_id' => Auth::id()],
            $request->except('_token') + ['user_id' => Auth::id()]
        );

        return redirect()->route('pendaftar.dashboard')->with('success', 'Biodata berhasil disimpan.');
    }

    public function uploadDokumen(Request $request)
    {
        $request->validate([
            'kk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'transkrip_nilai' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'slip_gaji' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'pas_foto' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
            'sertifikat_prestasi' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $dokumen = Dokumen::firstOrNew(['user_id' => Auth::id()]);

        foreach (['kk', 'transkrip_nilai', 'slip_gaji', 'pas_foto', 'sertifikat_prestasi'] as $field) {
            if ($request->hasFile($field)) {
                $dokumen->$field = $request->file($field)->store('dokumen', 'public');
            }
        }

        $dokumen->save();

        return redirect()->route('pendaftar.dashboard')->with('success', 'Dokumen berhasil diunggah.');
    }

    public function verifikasi($id)
    {
        $status = StatusPendaftaran::firstOrCreate(['user_id' => $id]);
        $status->status = 'Terverifikasi';
        $status->save();

        return redirect()->back()->with('success', 'Pendaftar berhasil diverifikasi.');
    }
}
