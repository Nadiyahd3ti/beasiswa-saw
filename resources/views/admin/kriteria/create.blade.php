@extends('layouts.admin')

@section('title', 'Tambah Kriteria')

@section('content')
<style>
    .page-wrapper {
        padding-top: 80px;
    }
</style>

<div class="container page-wrapper mt-4">
    <h3>Tambah Kriteria</h3>

    {{-- Tampilkan error validasi jika ada --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.kriteria.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nama_kriteria" class="form-label">Nama Kriteria</label>
            <input type="text" name="nama_kriteria" value="{{ old('nama_kriteria') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="atribut" class="form-label">Atribut</label>
            <select name="atribut" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="benefit" {{ old('atribut') == 'benefit' ? 'selected' : '' }}>Benefit</option>
                <option value="cost" {{ old('atribut') == 'cost' ? 'selected' : '' }}>Cost</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="bobot" class="form-label">Bobot (misal: 0.25)</label>
            <input type="number" name="bobot" value="{{ old('bobot') }}" class="form-control" step="0.01" min="0" max="1" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.kriteria.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
