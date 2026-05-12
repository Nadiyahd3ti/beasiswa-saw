@extends('layouts.admin')

@section('title', 'Kelola Pendaftar')

@section('content')
<style>
    .form-inline {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        margin-bottom: 20px;
    }

    .form-inline .form-control,
    .form-inline .btn {
        min-width: 200px;
    }

    .table th, .table td {
        vertical-align: middle !important;
        white-space: nowrap;
    }

    .dokumen-list {
        line-height: 1.3;
        font-size: 0.8rem;
    }
</style>

<div class="container-fluid pt-5 mt-4">
    <h3 class="fw-bold mb-4">Kelola Pendaftar</h3>

    {{-- Alert --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @elseif(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Form Pencarian dan Filter --}}
    <form method="GET" class="form-inline mb-3">
        <input type="text" name="search" class="form-control" placeholder="Cari nama, email, jurusan..." value="{{ request('search') }}">
        <select name="jalur" class="form-control">
            <option value="">Semua Jalur</option>
            @if($kuotaList->isNotEmpty())
                @foreach ($kuotaList as $jalur)
                    <option value="{{ $jalur }}" {{ request('jalur') == $jalur ? 'selected' : '' }}>{{ $jalur }}</option>
                @endforeach
            @endif
        </select>
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('admin.pendaftar') }}" class="btn btn-secondary">Reset</a>
    </form>

    {{-- Tombol Hitung SAW --}}
    <div class="mb-3">
        <a href="{{ route('admin.hitungSAW') }}" class="btn btn-success">
            <i class="bi bi-calculator"></i> Hitung SAW
        </a>
    </div>

    {{-- Tabel --}}
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover text-sm align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Jalur</th>
                    <th>TTL</th>
                    <th>JK</th>
                    <th>NIM</th>
                    <th>Semester</th>
                    <th>Alamat Domisili</th>
                    <th>Alamat KTP</th>
                    <th>No Telp</th>
                    <th>Agama</th>
                    <th>Warga</th>
                    <th>Instansi</th>
                    <th>Jurusan</th>
                    <th>IPK</th>
                    <th>Lulus</th>
                    <th>Ayah</th>
                    <th>Pekerjaan Ayah</th>
                    <th>Gaji Ayah</th>
                    <th>Ibu</th>
                    <th>Pekerjaan Ibu</th>
                    <th>Gaji Ibu</th>
                    <th>Tanggungan</th>
                    <th>No Orang Tua</th>
                    <th>Organisasi</th>
                    <th>Prestasi</th>
                    <th>Minat</th>
                    <th>Tujuan</th>
                    <th>Rencana</th>
                    <th>Status</th>
                    <th>Dokumen</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pendaftar as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->jalur_pendaftaran ?? '-' }}</td>
                        <td>{{ $item->biodata->tempat_lahir ?? '-' }}, {{ $item->biodata->tanggal_lahir ?? '-' }}</td>
                        <td>{{ $item->biodata->jenis_kelamin ?? '-' }}</td>
                        <td>{{ $item->biodata->nim ?? '-' }}</td>
                        <td>{{ $item->biodata->semester ?? '-' }}</td>
                        <td>{{ $item->biodata->alamat_domisili ?? '-' }}</td>
                        <td>{{ $item->biodata->alamat_ktp ?? '-' }}</td>
                        <td>{{ $item->biodata->no_telp ?? '-' }}</td>
                        <td>{{ $item->biodata->agama ?? '-' }}</td>
                        <td>{{ $item->biodata->kewarganegaraan ?? '-' }}</td>
                        <td>{{ $item->biodata->nama_instansi ?? '-' }}</td>
                        <td>{{ $item->biodata->jurusan ?? '-' }}</td>
                        <td>{{ $item->biodata->ipk ?? '-' }}</td>
                        <td>{{ $item->biodata->tahun_lulus ?? '-' }}</td>
                        <td>{{ $item->biodata->nama_ayah ?? '-' }}</td>
                        <td>{{ $item->biodata->pekerjaan_ayah ?? '-' }}</td>
                        <td>Rp{{ number_format($item->biodata->penghasilan_ayah ?? 0, 0, ',', '.') }}</td>
                        <td>{{ $item->biodata->nama_ibu ?? '-' }}</td>
                        <td>{{ $item->biodata->pekerjaan_ibu ?? '-' }}</td>
                        <td>Rp{{ number_format($item->biodata->penghasilan_ibu ?? 0, 0, ',', '.') }}</td>
                        <td>{{ $item->biodata->jumlah_tanggungan ?? '-' }}</td>
                        <td>{{ $item->biodata->no_telp_orangtua ?? '-' }}</td>
                        <td>{{ $item->biodata->pengalaman_organisasi ?? '-' }}</td>
                        <td>{{ $item->biodata->prestasi ?? '-' }}</td>
                        <td>{{ $item->biodata->minat_bakat ?? '-' }}</td>
                        <td>{{ $item->biodata->tujuan_beasiswa ?? '-' }}</td>
                        <td>{{ $item->biodata->rencana_setelah_lulus ?? '-' }}</td>
                        <td class="text-center">
                            @if ($item->status === 'Terverifikasi')
                                <span class="badge bg-success">✔</span>
                            @else
                                <form action="{{ route('admin.pendaftar.verifikasi', $item->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <button class="btn btn-sm btn-warning">Verifikasi</button>
                                </form>
                            @endif
                        </td>
                        <td class="dokumen-list">
                            @php $dok = $item->dokumen; @endphp
                            <ul class="list-unstyled">
                                <li>KK: {!! $dok?->kk ? '<a href="'.asset("storage/$dok->kk").'" target="_blank">Lihat</a>' : '×' !!}</li>
                                <li>Transkrip: {!! $dok?->transkrip_nilai ? '<a href="'.asset("storage/$dok->transkrip_nilai").'" target="_blank">Lihat</a>' : '×' !!}</li>
                                <li>KTP: {!! $dok?->ktp ? '<a href="'.asset("storage/$dok->ktp").'" target="_blank">Lihat</a>' : '×' !!}</li>
                                <li>Foto: {!! $dok?->pas_foto ? '<a href="'.asset("storage/$dok->pas_foto").'" target="_blank">Lihat</a>' : '×' !!}</li>
                                <li>Sertifikat: 
                                    @if ($dok?->sertifikat_prestasi)
                                        @php
                                            $sertifikatArray = json_decode($dok->sertifikat_prestasi, true);
                                        @endphp
                                        @if (is_array($sertifikatArray))
                                            @foreach ($sertifikatArray as $index => $sertif)
                                                <a href="{{ asset("storage/$sertif") }}" target="_blank">[{{ $index + 1 }}]</a>
                                            @endforeach
                                        @else
                                            ×
                                        @endif
                                    @else
                                        ×
                                    @endif
                                </li>
                            </ul>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="100" class="text-center text-muted">Belum ada data pendaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
