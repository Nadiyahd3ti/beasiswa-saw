<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beasiswa')</title>
    <link href="https://fonts.googleapis.com/css?family=Muli:300,400,700,900" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        .avatar-circle {
            width: 40px;
            height: 40px;
            background-color: #007bff;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 16px;
        }

        .dropdown-menu-right {
            right: 0;
            left: auto;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header class="site-navbar py-3 bg-white shadow-sm" role="banner">
    <div class="container d-flex justify-content-between align-items-center">
        <!-- Logo -->
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('pendaftar.dashboard') }}">
                <img src="{{ asset('assets/images/logo.jpg') }}" alt="Logo" style="height: 45px;">
            </a>
        </div>

        <!-- Menu -->
        <nav class="d-flex align-items-center gap-4">
            <a href="{{ route('pendaftar.dashboard') }}" class="text-success text-decoration-none fw-semibold">Dashboard</a>
            <a href="{{ route('pendaftar.biodata.index') }}" class="text-success text-decoration-none fw-semibold">Biodata</a>
            <a href="{{ route('pendaftar.dokumen') }}" class="text-success text-decoration-none fw-semibold">Dokumen</a>
            <a href="{{ route('pendaftar.status') }}" class="text-success text-decoration-none fw-semibold">Status</a>

            <!-- Dropdown Avatar -->
            <div class="dropdown">
                <button class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"
                    type="button" id="dropdownUserButton" data-bs-toggle="dropdown" aria-expanded="false">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end mt-2 shadow-sm" aria-labelledby="dropdownUserButton">
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>


    <!-- Main Content -->
    <main class="py-4">
        @yield('content')
    </main>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
