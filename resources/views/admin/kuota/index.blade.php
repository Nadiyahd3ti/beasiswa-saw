@extends('layouts.admin')

@section('title', 'Kelola Kuota Jalur')

@section('content')
<div class="container-fluid pt-5 mt-4">
    <h3 class="fw-bold mb-4">Daftar Kuota Jalur Pendaftaran</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.kuota.create') }}" class="btn btn-primary mb-3">+ Tambah Kuota</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Jalur Pendaftaran</th>
                <th>Kuota</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kuotaList as $index => $kuota)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $kuota->nama_jalur }}</td>
        <td>{{ $kuota->kuota }}</td>
        <td>
            <a href="{{ route('admin.kuota.edit', $kuota->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('admin.kuota.destroy', $kuota->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
@endforeach

@if ($kuotaList->isEmpty())
    <tr>
        <td colspan="4" class="text-center text-muted">Belum ada data kuota.</td>
    </tr>
@endif

        </tbody>
    </table>
</div>
@endsection
