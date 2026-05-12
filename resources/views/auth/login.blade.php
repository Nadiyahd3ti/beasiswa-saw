<!DOCTYPE html>
<html lang="en">

<head>
  <title>Login - Capaiedu</title>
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
  <link href="{{ asset('assets/css/jquery.mb.YTPlayer.min.css') }}" media="all" rel="stylesheet" type="text/css">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

  <style>
    .text-primary {
      color: #2f4a70 !important;
    }
    .btn-primary {
      background-color: #2f4a70 !important;
      border-color: #2f4a70 !important;
    }
    .btn-primary:hover {
      background-color: #243958 !important;
      border-color: #243958 !important;
    }
    a {
      color: #2f4a70;
    }
    a:hover {
      color: #1d2e47;
    }
  </style>
</head>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">
  <div class="site-wrap">

    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close mt-3">
          <span class="icon-close2 js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>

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
            <li><a href="{{ route('syarat') }}" class="nav-link text-left">Syarat & Ketentuan</a></li>
            <li><a href="{{ route('login') }}" class="nav-link text-left"><span class="icon-unlock-alt mr-2"></span> Log In</a></li>
            <li><a href="{{ route('register') }}" class="btn btn-primary px-3 py-1 ml-2 text-white"><span class="icon-users mr-2"></span> Register</a></li>
          </ul>
        </nav>
      </div>
    </header>

    <div class="site-section ftco-subscribe-1 site-blocks-cover pb-6" style="background-image: url('{{ asset('assets/images/bg_1.jpg') }}')">
      <div class="container">
        <div class="row align-items-end justify-content-center text-center">
          <div class="col-lg-7">
            <h2 class="mb-0 text-white">Login</h2>
            <p style="color: white;">Silakan masuk untuk mengakses informasi beasiswa dan status pendaftaran Anda.</p>
          </div>
        </div>
      </div>
    </div>

    <div class="site-section">
      <div class="container">
        @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
          @csrf
          <div class="row justify-content-center">
            <div class="col-md-5">
              <div class="row">
                <div class="col-md-12 form-group">
                  <label for="email">Email</label>
                  <input type="email" id="email" name="email" class="form-control form-control-lg" required>
                </div>
                <div class="col-md-12 form-group">
                  <label for="password">Password</label>
                  <input type="password" id="password" name="password" class="form-control form-control-lg" required>
                </div>
                <div class="col-md-12 form-group">
                  <label for="role">Masuk sebagai</label>
                  <select id="role" name="role" class="form-control form-control-lg" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="user">Pendaftar</option>
                  </select>
                </div>
              </div>

              <div class="row mt-3">
                <div class="col-12">
                  <input type="submit" value="Log In" class="btn btn-primary btn-lg px-5">
                </div>
              </div>

              <div class="row mt-3">
                <div class="col-12">
                  <p>Belum memiliki akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
                </div>
              </div>

            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div id="loader" class="show fullscreen">
    <svg class="circular" width="48px" height="48px">
      <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/>
      <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#2f4a70"/>
    </svg>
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
