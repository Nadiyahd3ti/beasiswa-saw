<!DOCTYPE html>
<html lang="en">
<head>
  <title>CapaiEdu.id — Beasiswa ULBI</title>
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
    .bg-primary { background-color: #2f4a70 !important; }
    .btn-primary { background-color: #2f4a70; border-color: #2f4a70; }
    .btn-primary:hover, .btn-primary:focus { background-color: #223552; border-color: #223552; }
    .icon-wrapper.bg-primary { background-color: #2f4a70 !important; }
    .section-title-underline span { border-bottom: 3px solid #2f4a70; padding-bottom: 5px; }
    .section-title-underline.style-2 span { border-bottom: 3px solid #ffffff !important; color: #ffffff; }
    #loader .path { stroke: #2f4a70; }
    html, body { margin: 0; padding: 0; }
    .feature-box { background: #fff; border-radius: 10px; padding: 25px; box-shadow: 0 3px 15px rgba(0,0,0,0.1); height: 100%; }
    .feature-box h5 { color: #2f4a70; font-weight: 700; }
  </style>
</head>

<body>

<header class="site-navbar py-0 js-sticky-header site-navbar-target" role="banner">
  <div class="d-flex justify-content-between align-items-center container">
    <div class="site-logo">
      <a href="{{ url('/') }}" class="d-block">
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

<!-- HERO SECTION -->
<div class="hero-slide owl-carousel site-blocks-cover">
  <div class="intro-section" style="background-image: url('{{ asset('assets/images/hero_1.jpg') }}')">
    <div class="container">
      <div class="row align-items-center text-center">
        <div class="col-lg-12 mx-auto" data-aos="fade-up">
          <h1>Pendaftaran Beasiswa ULBI</h1>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- BEASISWA SECTION -->
<div class="site-section bg-light">
  <div class="container">
    <div class="row mb-5 text-center">
      <div class="col-lg-8 mx-auto">
        <h2 class="section-title-underline mb-4"><span>Jenis Beasiswa</span></h2>
        <p class="lead">Berikut adalah jenis beasiswa yang tersedia di Universitas Logistik dan Bisnis Internasional (ULBI).</p>
      </div>
    </div>
    <div class="row">
      @php
        $beasiswas = [
          ['aperti-bumn', 'Aperti BUMN', 'Ditujukan untuk lulusan SMA/SMK/MA tahun 2023 dan 2024. Bebas biaya DPP & SPP hingga lulus.'],
          ['ikatan-dinas', 'Ikatan Dinas', 'Kerja sama dengan PT Pos Indonesia. Bebas biaya kuliah dan jaminan kerja setelah lulus.'],
          ['ypbpi', 'Beasiswa YPBPI', 'Untuk calon mahasiswa baru semua program D3 & S1, baik reguler maupun terapan.'],
          ['mitra', 'Beasiswa Mitra', 'Didanai mitra kerja ULBI dengan skema sesuai kesepakatan bersama.'],
          ['prestasi', 'Beasiswa Prestasi', 'Untuk mahasiswa dengan prestasi akademik/non-akademik, baik baru maupun aktif.'],
        ];
      @endphp
      @foreach ($beasiswas as $b)
      <div class="col-md-6 col-lg-4 mb-4">
        <div class="feature-box">
          <h5>{{ $b[1] }}</h5>
          <p>{{ $b[2] }}</p>
          <a href="{{ route('register.jalur', [$b[0]]) }}" class="btn btn-primary mt-3">Daftar Sekarang</a>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>

<!-- ABOUT -->
<div class="section-bg style-1" style="background-image: url('{{ asset('assets/images/about_1.jpg') }}');">
  <div class="container">
    <div class="row">
      <div class="col-lg-4">
        <h2 class="section-title-underline style-2"><span>Tentang Program Beasiswa Kami</span></h2>
      </div>
      <div class="col-lg-8">
        <p class="lead text-white">Kami percaya bahwa pendidikan adalah kunci untuk masa depan yang lebih baik. Melalui program beasiswa ini, kami berkomitmen untuk mendukung para pelajar berprestasi dan berpotensi tinggi agar dapat meraih impian akademiknya tanpa terbebani kendala finansial.</p>
      </div>
    </div>
  </div>
</div>

<!-- FOOTER -->
<footer class="site-footer bg-primary text-white py-4">
  <div class="container text-center">
    <p class="mb-2">© {{ date('Y') }} CapaiEdu.id — Universitas Logistik dan Bisnis Internasional</p>
    <p class="mb-0">Dikembangkan untuk menunjang sistem pendaftaran beasiswa multikriteria dengan transparan.</p>
  </div>
</footer>

<!-- LOADER -->
<div id="loader" class="show fullscreen">
  <svg class="circular" width="48px" height="48px">
    <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/>
    <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#2f4a70"/>
  </svg>
</div>

<!-- SCRIPTS -->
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
