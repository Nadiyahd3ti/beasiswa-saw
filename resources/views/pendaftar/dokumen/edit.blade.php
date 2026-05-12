@extends('layouts.app')

@section('title', 'Edit Dokumen')

@section('content')
<div class="container my-5 pt-5">
  <h4 class="mb-4">Edit Dokumen Beasiswa</h4>

  {{-- Notifikasi sukses --}}
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  {{-- Error validasi --}}
  @if($errors->any())
    <div class="alert alert-danger">
      <strong>Periksa kembali inputan Anda:</strong>
      <ul class="mb-0 mt-2">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('pendaftar.dokumen.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- KK --}}
    <div class="mb-3">
      <label for="kk">Kartu Keluarga</label><br>
      @if($dokumen->kk)
        <a href="{{ asset('storage/'.$dokumen->kk) }}" target="_blank">Lihat File Lama</a><br>
      @endif
      <input type="file" name="kk" class="form-control @error('kk') is-invalid @enderror">
      @error('kk') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Transkrip Nilai --}}
    <div class="mb-3">
      <label for="transkrip_nilai">Transkrip Nilai</label><br>
      @if($dokumen->transkrip_nilai)
        <a href="{{ asset('storage/'.$dokumen->transkrip_nilai) }}" target="_blank">Lihat File Lama</a><br>
      @endif
      <input type="file" name="transkrip_nilai" class="form-control @error('transkrip_nilai') is-invalid @enderror">
      @error('transkrip_nilai') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- KTP --}}
    <div class="mb-3">
      <label for="ktp">KTP</label><br>
      @if($dokumen->ktp)
        <a href="{{ asset('storage/'.$dokumen->ktp) }}" target="_blank">Lihat File Lama</a><br>
      @endif
      <input type="file" name="ktp" class="form-control @error('ktp') is-invalid @enderror">
      @error('ktp') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Pas Foto --}}
    <div class="mb-3">
      <label for="pas_foto">Pas Foto</label><br>
      @if($dokumen->pas_foto)
        <a href="{{ asset('storage/'.$dokumen->pas_foto) }}" target="_blank">Lihat File Lama</a><br>
      @endif
      <input type="file" name="pas_foto" class="form-control @error('pas_foto') is-invalid @enderror">
      @error('pas_foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Sertifikat Prestasi --}}
    <div class="mb-3">
      <label for="sertifikat_prestasi">Sertifikat Prestasi (Boleh lebih dari satu)</label><br>
      @if($dokumen->sertifikat_prestasi)
        @foreach(json_decode($dokumen->sertifikat_prestasi, true) as $file)
          <a href="{{ asset('storage/' . $file) }}" target="_blank">Lihat Sertifikat</a><br>
        @endforeach
      @endif
      <input type="file" name="sertifikat_prestasi[]" multiple class="form-control @error('sertifikat_prestasi.*') is-invalid @enderror">
      @error('sertifikat_prestasi.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Tombol --}}
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-success">Simpan Perubahan</button>
      <a href="{{ route('pendaftar.dokumen') }}" class="btn btn-secondary">Kembali</a>
    </div>
  </form>
</div>
@endsection
