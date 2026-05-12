@extends('layouts.admin')

@section('title', 'Detail Pendaftar')

@section('content')
<style>
    .detail-wrapper {
        padding-top: 90px;
        padding-bottom: 40px;
    }

    .card-header {
        background-color: #2f4a70 !important; /* biru dove */
        color: #fff !important;
        font-weight: 600;
    }

    .btn-dove {
        background-color: #2f4a70;
        color: white;
        border: none;
    }

    .btn-dove:hover {
        background-color: #263d5e;
        color: white;
    }
</style>

<div class="container detail-wrapper">
    <h4 class="mb-4 fw-bold">Detail Pendaftar: {{ $user->name }}</h4>

    {{-- INFORMASI PRIBADI --}}
    <div class="card mb-4">
        <div class="card-header">Informasi Pribadi</div>
        <div class="card-body">
            @if($biodata)
                <p><strong>Nama Lengkap:</strong> {{ $biodata->nama_lengkap }}</p>
                <p><strong>Tempat/Tanggal Lahir:</strong> {{ $biodata->tempat_lahir }}, {{ $biodata->tanggal_lahir }}</p>
                <p><strong>Jenis Kelamin:</strong> {{ $biodata->jenis_kelamin }}</p>
                <p><strong>Agama:</strong> {{ $biodata->agama }}</p>
                <p><strong>Kewarganegaraan:</strong> {{ $biodata->kewarganegaraan }}</p>
                <p><strong>Alamat Domisili:</strong> {{ $biodata->alamat_domisili }}</p>
                <p><strong>Alamat KTP:</strong> {{ $biodata->alamat_ktp }}</p>
                <p><strong>No Telepon:</strong> {{ $biodata->no_telp }}</p>
                <p><strong>Email:</strong> {{ $biodata->email }}</p>
            @else
                <p class="text-muted">Biodata belum diisi.</p>
            @endif
        </div>
    </div>

    {{-- INFORMASI PENDIDIKAN --}}
    <div class="card mb-4">
        <div class="card-header">Informasi Pendidikan</div>
        <div class="card-body">
            @if($biodata)
                <p><strong>Pendidikan Terakhir:</strong> {{ $biodata->pendidikan_terakhir }}</p>
                <p><strong>Nama Instansi:</strong> {{ $biodata->nama_instansi }}</p>
                <p><strong>Jurusan:</strong> {{ $biodata->jurusan }}</p>
                <p><strong>IPK:</strong> {{ $biodata->ipk }}</p>
                <p><strong>Tahun Lulus:</strong> {{ $biodata->tahun_lulus }}</p>
            @else
                <p class="text-muted">Data pendidikan belum tersedia.</p>
            @endif
        </div>
    </div>

    {{-- INFORMASI KELUARGA --}}
    <div class="card mb-4">
        <div class="card-header">Informasi Keluarga</div>
        <div class="card-body">
            @if($biodata)
                <p><strong>Nama Ayah:</strong> {{ $biodata->nama_ayah }}</p>
                <p><strong>Pekerjaan Ayah:</strong> {{ $biodata->pekerjaan_ayah }}</p>
                <p><strong>Penghasilan Ayah:</strong> Rp{{ number_format($biodata->penghasilan_ayah, 0, ',', '.') }}</p>

                <p><strong>Nama Ibu:</strong> {{ $biodata->nama_ibu }}</p>
                <p><strong>Pekerjaan Ibu:</strong> {{ $biodata->pekerjaan_ibu }}</p>
                <p><strong>Penghasilan Ibu:</strong> Rp{{ number_format($biodata->penghasilan_ibu, 0, ',', '.') }}</p>

                <p><strong>Jumlah Tanggungan:</strong> {{ $biodata->jumlah_tanggungan }}</p>
                <p><strong>Kontak Darurat:</strong> {{ $biodata->kontak_darurat }}</p>
            @else
                <p class="text-muted">Data keluarga belum tersedia.</p>
            @endif
        </div>
    </div>

    {{-- PENGALAMAN --}}
    <div class="card mb-4">
        <div class="card-header">Pengalaman & Prestasi</div>
        <div class="card-body">
            @if($biodata)
                <p><strong>Pengalaman Organisasi:</strong><br>{{ $biodata->pengalaman_organisasi ?: '-' }}</p>
                <p><strong>Prestasi:</strong><br>{{ $biodata->prestasi ?: '-' }}</p>
                <p><strong>Minat dan Bakat:</strong><br>{{ $biodata->minat_bakat ?: '-' }}</p>
            @else
                <p class="text-muted">Data pengalaman belum tersedia.</p>
            @endif
        </div>
    </div>

    {{-- MOTIVASI --}}
    <div class="card mb-4">
        <div class="card-header">Motivasi & Rencana</div>
        <div class="card-body">
            @if($biodata)
                <p><strong>Tujuan Mengikuti Beasiswa:</strong><br>{{ $biodata->tujuan_beasiswa ?: '-' }}</p>
                <p><strong>Rencana Setelah Lulus:</strong><br>{{ $biodata->rencana_setelah_lulus ?: '-' }}</p>
                <p><strong>Pernyataan Komitmen:</strong><br>{{ $biodata->pernyataan_komitmen ?: '-' }}</p>
            @else
                <p class="text-muted">Data motivasi belum tersedia.</p>
            @endif
        </div>
    </div>

    {{-- DOKUMEN --}}
    <div class="card mb-5">
        <div class="card-header">Dokumen Terunggah</div>
        <div class="card-body">
            @if($dokumen)
                <ul>
                    @foreach([
                        'kk' => 'Kartu Keluarga',
                        'transkrip_nilai' => 'Transkrip Nilai',
                        'slip_gaji' => 'Slip Gaji',
                        'pas_foto' => 'Pas Foto',
                        'sertifikat_prestasi' => 'Sertifikat Prestasi'
                    ] as $key => $label)
                        <li>
                            <strong>{{ $label }}:</strong>
                            @if($dokumen->$key)
                                <a href="{{ asset('storage/' . $dokumen->$key) }}" target="_blank" class="text-primary">Lihat Dokumen</a>
                            @else
                                <span class="text-muted">Belum diupload</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">Belum ada dokumen yang diunggah.</p>
            @endif
        </div>
    </div>

    <a href="{{ route('admin.pendaftar') }}" class="btn btn-dove">← Kembali</a>
</div>
@endsection
