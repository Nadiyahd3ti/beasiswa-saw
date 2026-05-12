<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kriteria;
use App\Models\KuotaJalur;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class SAWController extends Controller
{
    public function hitung()
    {
        // Ambil semua pendaftar + biodata
        $pendaftar = User::with('biodata')->where('role', 'pendaftar')->get();
        $kriteria = Kriteria::all();
        $kuotaList = KuotaJalur::pluck('kuota', 'nama_jalur')->toArray();

        if ($pendaftar->isEmpty()) {
            return back()->with('error', 'Tidak ada pendaftar.');
        }

        if ($kriteria->isEmpty()) {
            return back()->with('error', 'Data kriteria belum tersedia.');
        }

        $dataMatrix = [];
        $namaPendaftar = [];
        $atribut = [];
        $bobot = [];
        $userIds = [];
        $jalurMap = [];

        foreach ($kriteria as $k) {
            $atribut[] = strtolower($k->atribut);
            $bobot[] = floatval($k->bobot);
        }

        foreach ($pendaftar as $user) {
            $biodata = $user->biodata;
            if (!$biodata) continue;

            $baris = [];
            foreach ($kriteria as $k) {
                $field = strtolower(str_replace(' ', '_', $k->nama_kriteria));
                if (!isset($biodata->$field)) {
                    return back()->with('error', "Kolom '$field' tidak ditemukan di biodata {$user->name}.");
                }
                $baris[] = floatval($biodata->$field);
            }

            $dataMatrix[] = $baris;
            $namaPendaftar[] = $user->name;
            $userIds[] = $user->id;
            $jalurMap[] = $user->jalur_pendaftaran ?? 'Umum';
        }

        if (empty($dataMatrix)) {
            return back()->with('error', 'Tidak ada data valid untuk perhitungan.');
        }

        $inputData = [
            'data' => $dataMatrix,
            'atribut' => $atribut,
            'bobot' => $bobot
        ];

        $inputPath = storage_path('app/input.json');
        $outputPath = storage_path('app/output.json');
        File::put($inputPath, json_encode($inputData, JSON_PRETTY_PRINT));

        $pythonPath = 'C:\\Users\\ASUS\\AppData\\Local\\Programs\\Python\\Python313\\python.exe';
        $scriptPath = base_path('saw.py');
        $process = new Process([$pythonPath, $scriptPath, $inputPath, $outputPath]);
        $process->run();

        if (!$process->isSuccessful()) {
            return back()->with('error', 'Gagal menjalankan script Python: ' . $process->getErrorOutput());
        }

        if (!file_exists($outputPath)) {
            return back()->with('error', 'File output.json tidak ditemukan.');
        }

        $hasil = json_decode(file_get_contents($outputPath), true);
        if (!is_array($hasil)) {
            return back()->with('error', 'Format hasil output.json tidak valid.');
        }

        $ranking = [];
        foreach ($userIds as $i => $userId) {
            $ranking[] = [
                'id' => $userId,
                'nama' => $namaPendaftar[$i],
                'nilai' => $hasil[$i] ?? 0,
                'jalur' => $jalurMap[$i],
                'status' => 'Belum Terverifikasi'
            ];
        }

        usort($ranking, fn($a, $b) => $b['nilai'] <=> $a['nilai']);

        $terverifikasi = [];
        $kuotaTerpakai = [];

        foreach ($ranking as &$row) {
            $jalur = $row['jalur'];
            $userId = $row['id'];

            if (!isset($kuotaList[$jalur])) continue;
            $kuotaTerpakai[$jalur] = $kuotaTerpakai[$jalur] ?? 0;

            if ($kuotaTerpakai[$jalur] < $kuotaList[$jalur]) {
                User::where('id', $userId)
                    ->where('status', '!=', 'Terverifikasi')
                    ->update(['status' => 'Terverifikasi']);

                $kuotaTerpakai[$jalur]++;
                $terverifikasi[] = $userId;
                $row['status'] = 'Terverifikasi';
            }
        }

        return view('admin.hasil_saw', [
            'ranking' => $ranking,
            'terverifikasi' => $terverifikasi,
            'kuotaList' => $kuotaList
        ]);
    }
}
