<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Biodata;

class BiodataController extends Controller
{
    public function index()
    {
        if (!Auth::check() || Auth::user()->role !== 'pendaftar') {
            return redirect()->route('login')->withErrors('Silakan login terlebih dahulu.');
        }

        $biodata = Biodata::where('user_id', Auth::id())->first();
        return view('pendaftar.biodata.index', compact('biodata'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|string|max:50',
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Pria,Wanita',
            'agama' => 'required|string',
            'kewarganegaraan' => 'required|string',
            'alamat_domisili' => 'required|string',
            'alamat_ktp' => 'required|string',
            'no_telp' => 'required|string',
            'email' => 'required|email',
            'semester' => 'required|string',
            'nama_instansi' => 'required|string',
            'jurusan' => 'required|string',
            'ipk' => 'nullable|numeric|min:0|max:4',
            'tahun_lulus' => 'required|integer',
            'nama_ayah' => 'required|string',
            'pekerjaan_ayah' => 'required|string',
            'penghasilan_ayah' => 'nullable|numeric|min:0',
            'nama_ibu' => 'required|string',
            'pekerjaan_ibu' => 'required|string',
            'penghasilan_ibu' => 'nullable|numeric|min:0',
            'jumlah_tanggungan' => 'nullable|integer|min:0',
            'no_telp_orangtua' => 'required|string',
            'pengalaman_organisasi' => 'nullable|string',
            'prestasi' => 'nullable|string',
            'minat_bakat' => 'nullable|string',
            'tujuan_beasiswa' => 'required|string',
            'rencana_setelah_lulus' => 'required|string',
        ]);

        $validated['user_id'] = Auth::id();

        Biodata::updateOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        return redirect()->route('pendaftar.biodata.index')->with('success', 'Biodata berhasil disimpan.');
    }
}
