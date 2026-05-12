@extends('layouts.admin')

@section('title', 'Kelola Kriteria')

@section('content')
<style>
    .page-wrapper {
        padding-top: 80px;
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

<div class="container page-wrapper mt-4">
    <h3 class="mb-4 fw-bold">Daftar Kriteria</h3>

    {{-- Pesan sukses dari session --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Tombol tambah --}}
    <a href="{{ route('admin.kriteria.create') }}" class="btn btn-dove mb-3">+ Tambah Kriteria</a>

    {{-- Tabel Kriteria --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light text-center">
                <tr>
                    <th>No</th>
                    <th>Nama Kriteria</th>
                    <th>Atribut</th>
                    <th>Bobot</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kriteria as $index => $item)
                    <tr class="text-center">
                        <td>{{ $index + 1 }}</td>
                        <td class="text-start">{{ $item->nama_kriteria }}</td>
                        <td>{{ ucfirst($item->atribut) }}</td>
                        <td>{{ number_format($item->bobot, 2) }}</td>
                        <td>
                            {{-- Tombol Edit --}}
                            <a href="{{ route('admin.kriteria.edit', $item->id) }}" class="btn btn-sm btn-warning">Ubah</a>

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('admin.kriteria.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kriteria ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data kriteria.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
