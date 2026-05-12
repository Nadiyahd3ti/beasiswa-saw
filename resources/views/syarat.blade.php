<!DOCTYPE html>
<html lang="en">

<head>
  <title>Syarat & Ketentuan Beasiswa</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css?family=Muli:300,400,700,900" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/fonts/icomoon/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/fonts/flaticon/font/flaticon.css') }}">

  <!-- CSS Libraries -->
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/jquery.fancybox.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datepicker.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/aos.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/jquery.mb.YTPlayer.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

  <style>
    .text-primary {
      color: #2f4a70 !important;
    }
    .ul-check.primary li:before {
      color: #2f4a70;
    }
    .btn-primary {
      background-color: #2f4a70;
      border-color: #2f4a70;
    }
    .btn-primary:hover,
    .btn-primary:focus {
      background-color: #223552;
      border-color: #223552;
    }
  </style>
</head>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

  <div class="site-wrap">

    <header class="site-navbar py-0 js-sticky-header site-navbar-target" role="banner">
      <div class="d-flex justify-content-between align-items-center">
        <div class="site-logo">
          <a href="home.blade.php" class="d-block"></a>
        </div>

        <nav class="site-navigation text-right" role="navigation">
          <ul class="site-menu main-menu js-clone-nav d-none d-lg-flex mb-0 align-items-center">
            <li class="active"><a href="{{ route('home') }}" class="nav-link text-left">Beranda</a></li>
            <li><a href="{{ route('syarat') }}" class="nav-link text-left">Syarat & Ketentuan</a></li>
            <li>
              <a href="{{ route('login') }}" class="nav-link text-left">
                <span class="icon-unlock-alt mr-2"></span> Log In
              </a>
            </li>
            <li>
              <a href="{{ route('register') }}" class="btn btn-primary px-3 py-1 ml-2 text-white">
                <span class="icon-users mr-2"></span> Register
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </header>

    <div class="site-section ftco-subscribe-1 site-blocks-cover py-3" style="background-image: url('{{ asset('assets/images/bg_1.jpg') }}')">
      <div class="container">
        <div class="row align-items-end">
          <div class="col-lg-7">
            <h2 class="mb-0 text-white">Syarat & Ketentuan</h2>
            <p class="text-white">Informasi lengkap mengenai program beasiswa</p>
          </div>
        </div>
      </div>
    </div>

    <div class="custom-breadcrumns border-bottom py-2">
      <div class="container">
      </div>
    </div>
    <div class="site-section py-4">
      <div class="container">
        <div class="row">
          <div class="col-md-4 mb-4">
            <div class="p-3 bg-light rounded shadow-sm h-100">
              <h4 class="text-primary mb-3">Syarat Umum</h4>
              <ul class="list-unstyled ul-check primary">
                <li>Warga Negara Indonesia (WNI)</li>
                <li>Terdaftar sebagai mahasiswa aktif</li>
                <li>Tidak sedang menerima beasiswa lain</li>
                <li>Melampirkan dokumen valid</li>
              </ul>
            </div>
          </div>

          <div class="col-md-4 mb-4">
            <div class="p-3 bg-light rounded shadow-sm h-100">
              <h4 class="text-primary mb-3">Dokumen yang Diperlukan</h4>
              <ol class="list-unstyled ul-check primary">
                <li>Fotokopi KTP/kartu identitas lain</li>
                <li>Surat keterangan aktif kuliah</li>
                <li>Transkrip nilai terakhir</li>
                <li>Surat rekomendasi dari dosen</li>
                <li>Pas foto 3x4 & 4x6 masing 2 lembar</li>
              </ol>
            </div>
          </div>

          <div class="col-md-4 mb-4">
            <div class="p-3 bg-light rounded shadow-sm h-100">
              <h4 class="text-primary mb-3">Ketentuan Tambahan</h4>
              <ul class="list-unstyled ul-check primary">
                <li>IPK minimum 3.00</li>
                <li>Aktif kegiatan sosial</li>
                <li>Tidak melakukan pelanggaran hukum</li>
                <li>Melaporkan perkembangan studi</li>
              </ul>
            </div>
          </div>

        </div>
      </div>
    </div>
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
  <script src="{{ asset('assets/js/jquery.countdown.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.fancybox.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.sticky.js') }}"></script>
  <script src="{{ asset('assets/js/aos.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.mb.YTPlayer.min.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>

</body>

</html>
