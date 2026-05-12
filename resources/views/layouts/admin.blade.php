<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin')</title>

    <!-- Fonts & CSS -->
    <link href="https://fonts.googleapis.com/css?family=Muli:300,400,700,900" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        .dropdown-avatar {
            position: relative;
            display: inline-block;
        }

        .dropdown-menu-avatar {
            display: none;
            position: absolute;
            right: 0;
            top: 60px;
            background-color: #fff;
            min-width: 180px;
            box-shadow: 0 6px 12px rgba(0,0,0,.175);
            border-radius: 8px;
            z-index: 1000;
        }

        .dropdown-menu-avatar a,
        .dropdown-menu-avatar button {
            display: block;
            width: 100%;
            padding: 10px 15px;
            color: #333;
            background: none;
            border: none;
            text-align: left;
            text-decoration: none;
        }

        .dropdown-menu-avatar a:hover,
        .dropdown-menu-avatar button:hover {
            background-color: #f8f9fa;
        }

        .avatar-btn {
            background-color: #343a40;
            color: white;
            font-weight: bold;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dropdown-avatar.show .dropdown-menu-avatar {
            display: block;
        }

        .main-menu li {
            list-style: none;
        }

        .main-menu .nav-link.active {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- Header -->
<header class="site-navbar py-2 shadow-sm" style="background-color: #2f4a70;">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="site-logo">
            <a href="{{ route('admin.dashboard') }}" class="text-white fw-bold text-decoration-none">
                ADMIN PANEL
            </a>
        </div>

        <nav class="d-flex align-items-center">
            <ul class="main-menu d-none d-lg-flex mb-0 align-items-center text-white list-unstyled">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="nav-link text-white px-3 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.pendaftar') }}" class="nav-link text-white px-3 {{ request()->routeIs('admin.pendaftar') ? 'active' : '' }}">
                        Kelola Pendaftar
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.kriteria.index') }}" class="nav-link text-white px-3 {{ request()->routeIs('admin.kriteria.*') ? 'active' : '' }}">
                        Kriteria & Bobot
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.kuota.index') }}" class="nav-link text-white px-3 {{ request()->routeIs('admin.kuota.*') ? 'active' : '' }}">
                        Kuota Jalur
                    </a>
                </li>
            </ul>

            @auth
                <div class="dropdown-avatar ms-4" id="avatarDropdown">
                    <button class="avatar-btn" onclick="toggleAvatarDropdown()">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </button>
                    <div class="dropdown-menu-avatar">
                        <a href="{{ route('admin.profile.edit') }}">Profil Admin</a>
                        <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin logout?');">
                            @csrf
                            <button type="submit" class="text-danger">Logout</button>
                        </form>
                    </div>
                </div>
            @endauth
        </nav>
    </div>
</header>

<!-- Main Content -->
<main class="container mt-5 pt-3 mb-5">
    @yield('content')
</main>

<!-- JS Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

<script>
    function toggleAvatarDropdown() {
        document.getElementById("avatarDropdown").classList.toggle("show");
    }

    window.onclick = function(event) {
        if (!event.target.closest('.avatar-btn')) {
            var dropdowns = document.getElementsByClassName("dropdown-avatar");
            for (var i = 0; i < dropdowns.length; i++) {
                dropdowns[i].classList.remove('show');
            }
        }
    }
</script>

@stack('scripts')
</body>
</html>
