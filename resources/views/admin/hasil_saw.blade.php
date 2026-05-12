@extends('layouts.admin')

@section('title', 'Hasil Perhitungan SAW')

@section('content')
<div class="container-fluid pt-5 mt-4">
    <h3 class="fw-bold mb-4">Hasil Perhitungan SAW</h3>

    {{-- Pesan sukses atau error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Kuota Tersisa --}}
    @if(isset($kuotaTersisa) && count($kuotaTersisa) > 0)
        <div class="mb-3">
            <h6 class="fw-bold">Kuota Jalur Tersisa:</h6>
            <ul>
                @foreach($kuotaTersisa as $jalur => $sisa)
                    <li>{{ $jalur }}: {{ $sisa }} slot</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tombol Download PDF/Excel --}}
    <div class="mb-3">
        <a href="{{ route('admin.saw.export', ['format' => 'pdf']) }}" class="btn btn-danger me-2">
            <i class="bi bi-file-earmark-pdf"></i> Download PDF
        </a>
        <a href="{{ route('admin.saw.export', ['format' => 'excel']) }}" class="btn btn-success">
            <i class="bi bi-file-earmark-excel"></i> Download Excel
        </a>
    </div>

    {{-- Tabel Ranking --}}
    @if(count($ranking) > 0)
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>Peringkat</th>
                        <th>Nama Pendaftar</th>
                        <th>Jalur</th>
                        <th>Skor Akhir</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ranking as $index => $item)
                        <tr class="text-center">
                            <td><strong>{{ $index + 1 }}</strong></td>
                            <td class="text-start">
                                {{ $item['nama'] }}
                                @if($item['status'] === 'Terverifikasi')
                                    <span class="badge bg-success ms-1">✔ Terverifikasi</span>
                                @endif
                            </td>
                            <td>{{ $item['jalur'] }}</td>
                            <td>{{ number_format($item['nilai'], 4) }}</td>
                            <td>
                                @if($item['status'] === 'Terverifikasi')
                                    <span class="text-success fw-bold">Terverifikasi</span>
                                @else
                                    <span class="text-muted">Belum</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-warning">Belum ada data hasil perhitungan SAW.</div>
    @endif

    <div class="mt-4">
        <a href="{{ route('admin.pendaftar') }}" class="btn btn-secondary">← Kembali ke Kelola Pendaftar</a>
    </div>
</div>
@endsection
