<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Exports\SAWExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class SAWExportController extends Controller
{
    /**
     * Export hasil perhitungan SAW ke format PDF atau Excel
     *
     * @param  string  $format ('pdf' atau 'excel')
     * @return \Illuminate\Http\Response
     */
    public function export($format)
    {
        // Ambil semua pendaftar yang memiliki nilai SAW dan sudah diverifikasi
        $users = User::where('role', 'pendaftar')
            ->whereNotNull('nilai_saw') // pastikan field ini disimpan saat hitung SAW
            ->orderByDesc('nilai_saw')
            ->get();

        if ($users->isEmpty()) {
            return back()->with('error', 'Belum ada data hasil perhitungan SAW yang tersedia untuk diekspor.');
        }

        // Susun data ranking
        $ranking = [];
        foreach ($users as $index => $user) {
            $ranking[] = [
                'peringkat' => $index + 1,
                'nama'      => $user->name,
                'jalur'     => $user->jalur_pendaftaran ?? '-',
                'nilai'     => $user->nilai_saw ?? 0,
                'status'    => $user->status ?? '-',
            ];
        }

        // Export ke PDF
        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.exports.saw_pdf', compact('ranking'))
                      ->setPaper('a4', 'portrait');

            return $pdf->download('hasil_perhitungan_saw.pdf');
        }

        // Export ke Excel
        if ($format === 'excel') {
            return Excel::download(new SAWExport($ranking), 'hasil_perhitungan_saw.xlsx');
        }

        // Format tidak valid
        return back()->with('error', 'Format export tidak dikenali. Hanya mendukung PDF dan Excel.');
    }
}
