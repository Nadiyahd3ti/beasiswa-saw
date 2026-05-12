@extends('layouts.admin')

@section('title', 'Tambah Kuota Jalur')

@section('content')
<div class="container-fluid pt-5 mt-4">
    <h3 class="fw-bold mb-4">Tambah Kuota Jalur Pendaftaran</h3>

    <form action="{{ route('admin.kuota.store') }}" method="POST">
        @csrf

       <div class="mb-3">
    <label for="nama_jalur" class="form-label">Nama Jalur</label>
    <select name="nama_jalur" class="form-control" required>
        <option value="">-- Pilih Jalur Pendaftaran --</option>
        @foreach ($jalurList as $jalur)
            <option value="{{ $jalur }}" {{ old('nama_jalur') == $jalur ? 'selected' : '' }}>
                {{ $jalur }}
            </option>
        @endforeach
    </select>
</div>

        <div class="mb-3">
            <label for="kuota" class="form-label">Jumlah Kuota</label>
            <input type="number" name="kuota" class="form-control" required min="1">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.kuota.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
