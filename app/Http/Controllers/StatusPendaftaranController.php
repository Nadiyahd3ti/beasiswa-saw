<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StatusPendaftaran;
use App\Models\User;

class StatusPendaftaranController extends Controller
{
    /**
     * Tampilkan form edit status pendaftaran user (khusus admin).
     */
    public function edit($userId)
    {
        $user = User::findOrFail($userId);
        $status = StatusPendaftaran::firstOrNew(['user_id' => $userId]);

        return view('admin.status.edit', compact('user', 'status'));
    }

    /**
     * Simpan perubahan status pendaftaran user (khusus admin).
     */
    public function update(Request $request, $userId)
    {
        $request->validate([
            'status' => 'required|in:Diproses,Diterima,Ditolak',
            'catatan' => 'nullable|string|max:1000',
        ]);

        StatusPendaftaran::updateOrCreate(
            ['user_id' => $userId],
            [
                'status' => $request->status,
                'catatan' => $request->catatan,
            ]
        );

        return redirect()->route('admin.pendaftar.detail', $userId)
                         ->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    /**
     * (Opsional) Method untuk pendaftar melihat statusnya.
     */
    public function index()
    {
        $userId = auth()->id();
        $status = StatusPendaftaran::where('user_id', $userId)->first();

        return view('pendaftar.status', compact('status'));
    }
}
