@extends('layouts.admin')

@section('title', 'Edit Kuota Jalur')

@section('content')
<div class="container-fluid pt-5 mt-4">
    <h3 class="fw-bold mb-4">Edit Kuota: {{ $kuota->jalur }}</h3>

    <form action="{{ route('kuota.update', $kuota->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label for="jalur" class="form-label">Nama Jalur</label>
            <input type="text" name="jalur" class="form-control" value="{{ $kuota->jalur }}" required>
        </div>

        <div class="mb-3">
            <label for="kuota" class="form-label">Jumlah Kuota</label>
            <input type="number" name="kuota" class="form-control" value="{{ $kuota->kuota }}" required min="1">
        </div>

        <button type="submit" class="btn btn-primary">Perbarui</button>
        <a href="{{ route('admin.kuota.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
