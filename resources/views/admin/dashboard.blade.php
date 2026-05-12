@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <!-- Welcome Message -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <h2 class="fw-bold mb-3">Selamat Datang, Admin {{ Auth::user()->name }}</h2>
            <p class="text-muted">Ini adalah panel kontrol utama untuk mengelola sistem beasiswa.</p>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-primary">Total Pendaftar</h5>
                    <h3 class="fw-bold">{{ $totalPendaftar }}</h3>
                    <p class="text-muted">Jumlah seluruh pendaftar yang masuk.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-info">Lolos Seleksi</h5>
                    <h3 class="fw-bold">{{ $lolosSeleksi }}</h3>
                    <p class="text-muted">Pendaftar yang lolos tahap seleksi.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-warning">Belum Diverifikasi</h5>
                    <h3 class="fw-bold">{{ $belumVerifikasi }}</h3>
                    <p class="text-muted">Pendaftar yang masih menunggu verifikasi.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold">Aktivitas Terbaru Pendaftar</h5>
                </div>
                <div class="card-body">
                    @if($aktivitasTerbaru->isEmpty())
                        <p class="text-muted">Belum ada aktivitas terbaru.</p>
                    @else
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Nama Pendaftar</th>
                                    <th>Kegiatan</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($aktivitasTerbaru as $aktivitas)
                                <tr>
                                    <td>{{ $aktivitas->user->name }}</td>
                                    <td>{{ $aktivitas->kegiatan }}</td>
                                    <td>{{ \Carbon\Carbon::parse($aktivitas->created_at)->translatedFormat('d F Y, H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="row">
        <div class="col-md-12 mb-5">
            <div class="alert alert-info shadow-sm">
                <h5 class="mb-1">Ingin melihat data pendaftar lebih detail?</h5>
                <p>Klik menu <a href="{{ route('admin.pendaftar') }}"><strong>Kelola Pendaftar</strong></a> di navigasi untuk melihat dan memverifikasi data pendaftar secara lengkap.
</p>
            </div>
        </div>
    </div>
</div>
@endsection
