@extends('layouts.app')

@section('title', 'Upload Dokumen')

@section('content')
<div class="container mt-5 pt-5">
    <h3 class="mb-4">Upload Dokumen Beasiswa</h3>

    {{-- Notifikasi berhasil --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Validasi error --}}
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

    {{-- Form Upload --}}
    <form action="{{ route('pendaftar.dokumen.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Kartu Keluarga --}}
        <div class="mb-3">
            <label for="kk" class="form-label">Kartu Keluarga <span class="text-danger">*</span></label>
            <input type="file" name="kk" class="form-control @error('kk') is-invalid @enderror" required>
            @error('kk')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Transkrip Nilai --}}
        <div class="mb-3">
            <label for="transkrip_nilai" class="form-label">Transkrip Nilai</label>
            <input type="file" name="transkrip_nilai" class="form-control @error('transkrip_nilai') is-invalid @enderror">
            @error('transkrip_nilai')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- KTP --}}
        <div class="mb-3">
            <label for="ktp" class="form-label">KTP</label>
            <input type="file" name="ktp" class="form-control @error('ktp') is-invalid @enderror">
            @error('ktp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Pas Foto --}}
        <div class="mb-3">
            <label for="pas_foto" class="form-label">Pas Foto</label>
            <input type="file" name="pas_foto" class="form-control @error('pas_foto') is-invalid @enderror">
            @error('pas_foto')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Sertifikat Prestasi --}}
        <div class="mb-3">
            <label for="sertifikat_prestasi" class="form-label">Sertifikat Prestasi (Boleh lebih dari satu)</label>
            <input type="file" name="sertifikat_prestasi[]" multiple class="form-control @error('sertifikat_prestasi.*') is-invalid @enderror">
            @error('sertifikat_prestasi.*')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tombol Aksi --}}
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('pendaftar.dokumen') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
