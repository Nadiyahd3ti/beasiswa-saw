@extends('layouts.app')

@section('title', 'Dashboard Pendaftar')

@section('content')
<style>
    /* Hapus margin/padding bawaan browser */
    html, body {
        margin: 0 !important;
        padding: 0 !important;
        background-color: #c0d1ea; /* Biru dove full */
    }

    /* Buat semua teks dalam kontainer utama berwarna putih */
    .dashboard-wrapper {
        padding: 2rem;
        border-radius: 10px;
        color: rgb(58, 56, 56);
    }

    /* Pastikan teks yang biasanya 'text-muted' tetap terlihat di background gelap */
    .text-muted {
        color: #1f1d1d !important;
    }

    /* Kartu tetap putih agar kontras */
    .card {
        background-color: white;
    }
</style>

<div class="dashboard-wrapper">
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <h3>Selamat Datang, {{ auth()->user()->name }}</h3>
                <p class="text-muted">Berikut adalah ringkasan aktivitas pendaftaran beasiswamu.</p>
            </div>
        </div>

        <!-- Ringkasan Aktivitas -->
        <div class="row g-4">
            <!-- Biodata -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-2 fs-2">📋</div>
                        <h5 class="card-title mb-1">Biodata</h5>
                        <p class="text-muted mb-2">
                            @if($biodata)
                                <span class="badge bg-success">Sudah Diisi</span>
                            @else
                                <span class="badge bg-secondary">Belum Diisi</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Dokumen -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-2 fs-2">📄</div>
                        <h5 class="card-title mb-1">Dokumen</h5>
                        <p class="text-muted mb-2">
                            @if($dokumen)
                                <span class="badge bg-success">Sudah Upload</span>
                            @else
                                <span class="badge bg-secondary">Belum Upload</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-2 fs-2">✅</div>
                        <h5 class="card-title mb-1">Status Pendaftaran</h5>
                        <p class="text-muted mb-2">
                            @if($status)
                                <span class="badge bg-success">{{ ucfirst($status->status) }}</span>
                            @else
                                <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
