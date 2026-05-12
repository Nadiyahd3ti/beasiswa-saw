<!-- resources/views/admin/login.blade.php -->

@extends('layouts.admin') {{-- atau sesuaikan jika pakai layout lain --}}

@section('title', 'Login Admin')

@section('content')
<div class="container mt-5">
    <h2 class="text-center">Login Admin</h2>

    @if(session('error'))
        <div class="alert alert-danger mt-2">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST">
        @csrf
        <div class="form-group mt-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required placeholder="admin">
        </div>
        <div class="form-group mt-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required placeholder="admin123">
        </div>
        <button type="submit" class="btn btn-primary mt-3">Login</button>
    </form>
</div>
@endsection
