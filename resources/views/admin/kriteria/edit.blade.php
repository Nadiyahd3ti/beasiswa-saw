@extends('layouts.admin')

@section('title', 'Edit Kriteria')

@section('content')
<style>
    .page-wrapper {
        padding-top: 90px;
        padding-bottom: 40px;
    }
</style>

<div class="container page-wrapper">
    <h3>Edit Kriteria</h3>

    {{-- Tampilkan pesan validasi --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.kriteria.update', $kriteria->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Nama Kriteria --}}
        <div class="mb-3">
            <label for="nama_kriteria" class="form-label">Nama Kriteria</label>
            <input type="text" 
                   name="nama_kriteria" 
                   value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}" 
                   class="form-control" required>
        </div>

        {{-- Atribut --}}
        <div class="mb-3">
            <label for="atribut" class="form-label">Atribut</label>
            <select name="atribut" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="benefit" {{ old('atribut', $kriteria->atribut) === 'benefit' ? 'selected' : '' }}>Benefit</option>
                <option value="cost" {{ old('atribut', $kriteria->atribut) === 'cost' ? 'selected' : '' }}>Cost</option>
            </select>
        </div>

        {{-- Bobot --}}
        <div class="mb-3">
            <label for="bobot" class="form-label">Bobot</label>
            <input type="number" 
                   name="bobot" 
                   value="{{ old('bobot', number_format($kriteria->bobot, 2, '.', '')) }}" 
                   class="form-control" step="0.01" min="0" max="1" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('admin.kriteria.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
