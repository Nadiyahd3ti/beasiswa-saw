@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<style>
    body {
        background-color: #c0d1ea; /* Biru utama Bootstrap */
    }

    .avatar-preview {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ddd;
    }

    .content-wrapper {
        padding-top: 100px; /* Tambahkan ruang agar tidak tertindih header */
        padding-bottom: 50px;
    }

    .card {
        background-color: white;
    }

    .card-body h5 {
        font-weight: bold;
        color: #000;
    }

    .avatar-initial {
        width: 70px;
        height: 70px;
        font-size: 24px;
        font-weight: bold;
        background-color: white;
        color: #0d6efd;
        border: 2px solid #ccc;
    }
</style>

<div class="container content-wrapper">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <!-- Avatar & Nama -->
            <div class="d-flex align-items-center mb-4">
                <div class="rounded-circle d-flex justify-content-center align-items-center avatar-initial">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="ms-3 text-white">
                    <h4 class="mb-0">{{ strtoupper($user->name) }}</h4>
                    <a href="{{ route('profile.edit') }}" class="text-light text-decoration-none small">Lihat Profil →</a>
                </div>
            </div>

            <!-- Notifikasi -->
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('password_success'))
                <div class="alert alert-success">{{ session('password_success') }}</div>
            @endif

            <div class="row g-4">
                <!-- Form Edit Profil -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body">
                            <h5 class="mb-3">Edit Profil</h5>

                            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" id="name" name="name" class="form-control rounded-3"
                                           value="{{ old('name', $user->name) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label for="avatar" class="form-label">Foto Profil</label>
                                    <input type="file" name="avatar" id="avatar" class="form-control rounded-3">
                                    @if ($user->avatar)
                                        <div class="mt-3">
                                            <img src="{{ asset('storage/' . $user->avatar) }}"
                                                 class="avatar-preview"
                                                 alt="Foto Profil">
                                        </div>
                                    @endif
                                </div>

                                <button type="submit" class="btn btn-primary px-4 rounded-pill">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Form Ubah Password -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body">
                            <h5 class="mb-3">Ubah Password</h5>

                            <form action="{{ route('profile.updatePassword') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="current_password" class="form-label">Password Saat Ini</label>
                                    <input type="password" name="current_password" id="current_password"
                                           class="form-control rounded-3" required>
                                </div>

                                <div class="mb-3">
                                    <label for="new_password" class="form-label">Password Baru</label>
                                    <input type="password" name="new_password" id="new_password"
                                           class="form-control rounded-3" required>
                                </div>

                                <div class="mb-3">
                                    <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                                           class="form-control rounded-3" required>
                                </div>

                                <button type="submit" class="btn btn-primary px-4 rounded-pill">Ubah Password</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div> <!-- /.row -->

        </div>
    </div>
</div>
@endsection
