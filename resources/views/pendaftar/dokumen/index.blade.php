@extends('layouts.app')

@section('title', 'Dokumen Pendaftaran')

@section('content')
<style>
  html, body {
    margin: 0;
    padding: 0;
    background-color: #c0d1ea;
  }

  .content-wrapper {
    padding-top: 100px;
    padding-bottom: 40px;
  }

  .card-custom {
    background-color: #c0d1ea;
    color: #000;
    border: none;
  }

  .card-custom a {
    color: #2b2b2b;
    font-weight: 600;
  }

  .list-group-item-custom {
    background-color: #e7ecf3;
    color: #2d2d2d;
    border: 1px solid #cfd8e1;
  }

  .list-group-item-custom strong {
    color: #1a1a1a;
  }

  .list-group-item-custom .text-danger,
  .list-group-item-custom .text-muted {
    font-weight: 500;
  }

  .btn-warning,
  .btn-primary {
    border: none;
  }

  .alert-success,
  .alert-info {
    background-color: #e0f7fa;
    color: #004d40;
    border: none;
  }
</style>

<div class="container content-wrapper">
  <h4 class="mb-4 text-dark">Dokumen Pendaftaran</h4>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($dokumen)
    <div class="card shadow card-custom">
      <div class="card-body">
        <ul class="list-group">

          {{-- KK --}}
          <li class="list-group-item list-group-item-custom">
            <strong>Kartu Keluarga:</strong>
            @if($dokumen->kk)
              <a href="{{ asset('storage/'.$dokumen->kk) }}" target="_blank">Lihat File</a>
            @else
              <span class="text-danger">Belum diunggah</span>
            @endif
          </li>

          {{-- Transkrip --}}
          <li class="list-group-item list-group-item-custom">
            <strong>Transkrip Nilai:</strong>
            @if($dokumen->transkrip_nilai)
              <a href="{{ asset('storage/'.$dokumen->transkrip_nilai) }}" target="_blank">Lihat File</a>
            @else
              <span class="text-danger">Belum diunggah</span>
            @endif
          </li>

          {{-- KTP --}}
          <li class="list-group-item list-group-item-custom">
            <strong>KTP:</strong>
            @if($dokumen->ktp)
              <a href="{{ asset('storage/'.$dokumen->ktp) }}" target="_blank">Lihat File</a>
            @else
              <span class="text-danger">Belum diunggah</span>
            @endif
          </li>

          {{-- Pas Foto --}}
          <li class="list-group-item list-group-item-custom">
            <strong>Pas Foto:</strong>
            @if($dokumen->pas_foto)
              <a href="{{ asset('storage/'.$dokumen->pas_foto) }}" target="_blank">Lihat File</a>
            @else
              <span class="text-danger">Belum diunggah</span>
            @endif
          </li>

          {{-- Sertifikat Prestasi (Multiple) --}}
          <li class="list-group-item list-group-item-custom">
            <strong>Sertifikat Prestasi:</strong>
            @if($dokumen->sertifikat_prestasi)
              @php
                $sertifikatFiles = json_decode($dokumen->sertifikat_prestasi, true);
              @endphp
              @if(is_array($sertifikatFiles) && count($sertifikatFiles) > 0)
                <ul class="mt-2 mb-0 ps-3">
                  @foreach($sertifikatFiles as $file)
                    <li>
                      <a href="{{ asset('storage/' . $file) }}" target="_blank">Lihat File {{ $loop->iteration }}</a>
                    </li>
                  @endforeach
                </ul>
              @else
                <span class="text-muted">Tidak ada</span>
              @endif
            @else
              <span class="text-muted">Tidak ada</span>
            @endif
          </li>
        </ul>

        <a href="{{ route('pendaftar.dokumen.edit') }}" class="btn btn-warning mt-3">Ubah Dokumen</a>
      </div>
    </div>
  @else
    <div class="alert alert-info mt-3">Anda belum mengunggah dokumen.</div>
    <a href="{{ route('pendaftar.dokumen.create') }}" class="btn btn-primary mt-2">Unggah Dokumen</a>
  @endif
</div>
@endsection
