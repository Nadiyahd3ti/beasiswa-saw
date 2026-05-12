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
        /* --- Avatar Dropdown Style --- */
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

        .dropdown-menu-avatar a {
            display: block;
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
        }

        .dropdown-menu-avatar a:hover {
            background-color: #f8f9fa;
        }

        .avatar-btn {
            background-color: #0d6efd;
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

        /* =============================
           BUTTON & TEXT COLOR OVERRIDE
        ============================= */
        .btn-primary,
        .btn-outline-primary,
        .btn-dark,
        .btn-outline-dark {
            background-color: #0d6efd !important;
            border-color: #0d6efd !important;
            color: white !important;
        }

        .btn-outline-primary:hover,
        .btn-outline-dark:hover {
            background-color: #084298 !important;
            border-color: #084298 !important;
            color: #fff !important;
        }

        .text-success {
            color: #0d6efd !important;
        }

        .alert-success {
            background-color: #cfe2ff !important;
            border-color: #b6d4fe !important;
            color: #084298 !important;
        }
    </style>
</head>
<body style="margin: 0; padding: 0;"> <!-- memastikan tidak ada spasi dari margin default -->

<!-- Header -->
<header class="site-navbar py-2 bg-light shadow-sm js-sticky-header site-navbar-target" role="banner">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="site-logo">
            <a href="{{ route('pendaftar.dashboard') }}" class="d-block">
                <img src="{{ asset('assets/images/logobaru.png') }}" alt="Logo" class="img-fluid" style="max-height: 50px;">
            </a>
        </div>

        <nav class="site-navigation d-flex align-items-center" role="navigation">
            <ul class="site-menu main-menu js-clone-nav d-none d-lg-flex mb-0 align-items-center">
                <li><a href="{{ route('pendaftar.dashboard') }}" class="nav-link">Dashboard</a></li>
                <li><a href="{{ route('pendaftar.biodata.index') }}" class="nav-link">Biodata</a></li>
                <li><a href="{{ route('pendaftar.dokumen') }}" class="nav-link">Upload Dokumen</a></li>
                <li><a href="{{ route('pendaftar.status') }}" class="nav-link">Status</a></li>
            </ul>

            <!-- Dropdown Avatar -->
            <div class="dropdown-avatar ms-4" id="avatarDropdown">
                <button class="avatar-btn" onclick="toggleAvatarDropdown()">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </button>
                <div class="dropdown-menu-avatar">
                    <a href="{{ route('profile.edit') }}">Edit Profil</a>
                    <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin keluar?');">
                        @csrf
                        <button type="submit" class="w-100 text-start btn btn-link px-3 py-2 text-danger">Logout</button>
                    </form>
                </div>
            </div>
        </nav>
    </div>
</header>

<!-- Content -->
@yield('content')

<!-- Scripts -->
<script src="{{ asset('assets/js/jquery-3.3.1.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

<script>
    function toggleAvatarDropdown() {
        document.getElementById("avatarDropdown").classList.toggle("show");
    }

    // Close dropdown if clicked outside
    window.onclick = function(event) {
        if (!event.target.matches('.avatar-btn')) {
            var dropdowns = document.getElementsByClassName("dropdown-avatar");
            for (var i = 0; i < dropdowns.length; i++) {
                dropdowns[i].classList.remove('show');
            }
        }
    }
</script>

</body>
</html>
