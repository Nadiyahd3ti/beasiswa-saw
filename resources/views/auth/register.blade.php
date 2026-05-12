<!DOCTYPE html>
<html lang="en">

<head>
  <title>Register | Beasiswa</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link href="https://fonts.googleapis.com/css?family=Muli:300,400,700,900" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/fonts/icomoon/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/jquery.fancybox.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datepicker.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/fonts/flaticon/font/flaticon.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/aos.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/jquery.mb.YTPlayer.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

  <style>
    .form-wrapper {
      max-width: 500px;
      margin: 0 auto;
    }

    .btn-primary {
      background-color: #2f4a70 !important;
      border-color: #2f4a70 !important;
    }

    .btn-primary:hover {
      background-color: #1f3350 !important;
      border-color: #1f3350 !important;
    }

    .form-control:focus {
      border-color: #2f4a70;
      box-shadow: 0 0 0 0.2rem rgba(47, 74, 112, 0.25);
    }

    .site-navbar .btn-primary {
      background-color: #2f4a70 !important;
      border: none;
    }

    .site-navbar .btn-primary:hover {
      background-color: #1f3350 !important;
    }
  </style>
</head>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">
  <div class="site-wrap">
    <!-- Navbar -->
    <header class="site-navbar py-0 js-sticky-header site-navbar-target" role="banner">
      <div class="d-flex justify-content-between align-items-center">
        <div class="site-logo">
          <a href="{{ route('home') }}" class="d-block">
            <img src="{{ asset('assets/images/logobaru.png') }}" alt="Logo" class="img-fluid">
          </a>
        </div>
        <nav class="site-navigation text-right" role="navigation">
          <ul class="site-menu main-menu js-clone-nav d-none d-lg-flex mb-0 align-items-center">
            <li class="active"><a href="{{ route('home') }}" class="nav-link text-left">Beranda</a></li>
            <li class="has-children">
              <a href="#" class="nav-link text-left">Tentang</a>
              <ul class="dropdown">
                <li><a href="#">Tentang Beasiswa</a></li>
                <li><a href="#">Timeline Pendaftaran</a></li>
              </ul>
            </li>
            <li><a href="{{ route('syarat') }}" class="nav-link text-left">Syarat & Ketentuan</a></li>
            <li><a href="{{ route('login') }}" class="nav-link text-left"><span class="icon-unlock-alt mr-2"></span> Login</a></li>
            <li><a href="{{ route('register') }}" class="btn btn-primary px-3 py-1 ml-2 text-white"><span class="icon-users mr-2"></span> Register</a></li>
          </ul>
        </nav>
      </div>
    </header>

    <!-- Hero Section -->
    <div class="site-section ftco-subscribe-1 site-blocks-cover pb-6" style="background-image: url('{{ asset('assets/images/bg_1.jpg') }}')">
      <div class="container">
        <div class="row align-items-end justify-content-center text-center">
          <div class="col-lg-7">
            <h2 class="mb-0 text-white">Register</h2>
            <p class="text-white">Daftar untuk mengikuti program beasiswa dan pantau status pengajuan Anda.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Register Form -->
    <div class="site-section">
      <div class="container">
        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="form-wrapper">
          <form method="POST" action="{{ route('register') }}">
            @csrf

            @php
              $jalur = session('jalur_pendaftaran', old('jalur_pendaftaran'));
            @endphp

            @if($jalur)
              <input type="hidden" name="jalur_pendaftaran" value="{{ $jalur }}">
              <div class="alert alert-info">
                Mendaftar untuk jalur <strong>{{ $jalur }}</strong>
              </div>
            @else
              <div class="form-group">
                <label for="jalur_pendaftaran">Pilih Jalur Pendaftaran</label>
                <select name="jalur_pendaftaran" class="form-control" required>
                  <option value="">-- Pilih Jalur --</option>
                  <option value="Aperti BUMN">Aperti BUMN</option>
                  <option value="Ikatan Dinas">Ikatan Dinas</option>
                  <option value="YPBPI">YPBPI</option>
                  <option value="Mitra">Mitra</option>
                  <option value="Prestasi">Prestasi</option>
                </select>
              </div>
            @endif

            <div class="form-group">
              <label for="name">Nama Lengkap</label>
              <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control form-control-lg" required>
            </div>
            <div class="form-group">
              <label for="email">Alamat Email</label>
              <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg" required>
            </div>
            <div class="form-group">
              <label for="password">Kata Sandi</label>
              <input type="password" id="password" name="password" class="form-control form-control-lg" required>
            </div>
            <div class="form-group">
              <label for="password_confirmation">Konfirmasi Kata Sandi</label>
              <input type="password" id="password_confirmation" name="password_confirmation" class="form-control form-control-lg" required>
            </div>
            <div class="form-group text-center mt-4">
              <input type="submit" value="Daftar Sekarang" class="btn btn-primary btn-lg px-5">
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('assets/js/jquery-3.3.1.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery-migrate-3.0.1.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery-ui.js') }}"></script>
  <script src="{{ asset('assets/js/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.stellar.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.countdown.min.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap-datepicker.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.easing.1.3.js') }}"></script>
  <script src="{{ asset('assets/js/aos.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.fancybox.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.sticky.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.mb.YTPlayer.min.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
