<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class KriteriaController extends Controller
{
    // Menampilkan semua kriteria
    public function index()
    {
        $kriteria = Kriteria::all();
        return view('admin.kriteria.index', compact('kriteria'));
    }

    // Tampilkan form tambah kriteria
    public function create()
    {
        return view('admin.kriteria.create');
    }

    // Simpan kriteria baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kriteria' => 'required|string|max:255',
            'atribut' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0|max:1'
        ]);

        Kriteria::create([
            'nama_kriteria' => $request->nama_kriteria,
            'atribut' => $request->atribut,
            'bobot' => $request->bobot
        ]);

        return redirect()->route('admin.kriteria.index')->with('success', 'Kriteria berhasil ditambahkan.');
    }

    // Tampilkan form edit kriteria
    public function edit($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        return view('admin.kriteria.edit', compact('kriteria'));
    }

    // Update data kriteria
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kriteria' => 'required|string|max:255',
            'atribut' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0|max:1'
        ]);

        // Logging data request untuk debugging (sementara saja)
        Log::info('Update kriteria data:', $request->all());

        $kriteria = Kriteria::findOrFail($id);

        // Update data
        $kriteria->nama_kriteria = $request->nama_kriteria;
        $kriteria->atribut = $request->atribut;
        $kriteria->bobot = $request->bobot;

        // Simpan dan periksa apakah berhasil
        if ($kriteria->save()) {
            return redirect()->route('admin.kriteria.index')->with('success', 'Kriteria berhasil diperbarui.');
        } else {
            return back()->with('error', 'Gagal memperbarui kriteria.');
        }
    }

    // Hapus kriteria
    public function destroy($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->delete();

        return redirect()->route('admin.kriteria.index')->with('success', 'Kriteria berhasil dihapus.');
    }
}
