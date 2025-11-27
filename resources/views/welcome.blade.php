<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>KASPACE | Beranda</title>

  <!-- Favicons -->
  <link href="{{ asset ('enno/assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset ('enno/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&family=Raleway:wght@100;200;300;400;500;600;700;800;900&family=Ubuntu:wght@300;400;500;700&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset ('enno/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset ('enno/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset ('enno/assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset ('enno/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset ('enno/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('enno/assets/css/main.css') }}" rel="stylesheet">

  <!-- ===== CUSTOM COLOR THEME (#BDDDE4) ===== -->
  <style>
    /* HEADER COLOR */
    .header {
      background-color: #BDDDE4 !important;
    }

    /* NAV ACTIVE + HOVER */
    .navmenu ul li a.active,
    .navmenu ul li a:hover {
      color: #2a2a2a !important;
    }

    /* BUTTON STYLE */
    .btn-getstarted,
    .btn-get-started {
      background-color: #BDDDE4 !important;
      border-color: #BDDDE4 !important;
      color: #000 !important;
      border-radius: 25px;
      padding: 10px 25px;
      font-weight: 500;
    }

    .btn-getstarted:hover,
    .btn-get-started:hover {
      background-color: #a4c8d0 !important;
      border-color: #a4c8d0 !important;
    }

    /* SECTION TITLE ACCENT COLOR */
    .section-title span,
    .section-title h2::after {
      color: #BDDDE4 !important;
      border-color: #BDDDE4 !important;
    }

    /* SCROLL TOP */
    #scroll-top {
      background-color: #BDDDE4 !important;
    }

    #scroll-top:hover {
      background-color: #a4c8d0 !important;
    }

    /* FOOTER TITLE COLOR */
    .footer .sitename {
      color: #BDDDE4 !important;
    }

    /* PENTING!
       Jangan ubah hero supaya tetap PUTIH */
    #hero {
      background: #ffffff !important;
    }
  </style>

</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="#" class="logo d-flex align-items-center me-auto">
        <h1 class="sitename">KASPACE</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Beranda</a></li>
          <li><a href="#about">Tentang Kita</a></li>
          <li><a href="#contact">Kontak</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="{{ route('register') }}">Login</a>

    </div>
  </header>

  <main class="main">

    <!-- Hero -->
    <section id="hero" class="hero section">
      <div class="container">
        <div class="row gy-4">

          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="fade-up">
            <h1>KASPACE</h1>
            <p>Ruang Cerdas untuk Mengatur Uang Kas.</p>
            <div class="d-flex">
              <a href="{{ route('register') }}" class="btn-get-started">Login</a>
            </div>
          </div>

          <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="100">
            <img src="{{ asset('enno/assets/img/hero-img.png') }}" class="img-fluid animated" alt="">
          </div>

        </div>
      </div>
    </section>
    <!-- End Hero -->

    <!-- About -->
    <section id="about" class="about section">
      <div class="container section-title" data-aos="fade-up">
        <span>Tentang Kita<br></span>
        <h2>Tentang Kita</h2>
        <p>KASPACE ini dibuat untuk membantu teman-teman sekelas dalam melihat info kas kelas.</p>
      </div>

      <div class="container">
        <div class="row gy-4">
          <div class="col-xl-12 content" data-aos="fade-up" data-aos-delay="200">
            <h3>KASPACE dibuat untuk memudahkan pengelolaan keuangan kelas secara transparan dan efisien.</h3>
            <ul>
              <li><i class="bi bi-check2-all"></i> Mengetahui jumlah iuran yang sudah dibayar dan yang tertunggak</li>
              <li><i class="bi bi-check2-all"></i> Melihat laporan kas kelas secara real-time</li>
              <li><i class="bi bi-check2-all"></i> Meningkatkan transparansi pengelolaan dana</li>
            </ul>
          </div>
        </div>
      </div>
    </section>
    <!-- End About -->

    <!-- Contact -->
    <section id="contact" class="contact section">

      <div class="container section-title" data-aos="fade-up">
        <span>Contact</span>
        <h2>Kontak</h2>
        <p>Jika ada pertanyaan terkait kas kelas, hubungi kontak berikut.</p>
      </div>

      <div class="container">

        <div class="row gy-5">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="member">
              <div class="pic"><img src="assets/img/team/team-1.jpg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Irlan Sugih Pranoto</h4>
                <span>Wali Kelas</span>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="member">
              <div class="pic"><img src="assets/img/team/team-2.jpg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Tantri Yani Herawati</h4>
                <span>Bendahara</span>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="member">
              <div class="pic"><img src="assets/img/team/team-3.jpg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Rini Silsiana Wahyuni</h4>
                <span>Wakil Bendahara</span>
              </div>
            </div>
          </div>

        </div>

      </div>

    </section>
    <!-- End Contact -->

  </main>

  <footer id="footer" class="footer">
    <div class="container copyright text-center mt-4">
      <p>© <strong class="px-1 sitename">Nadya & Tantri</strong> All Rights Reserved</p>
    </div>
  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
  </a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('enno/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('enno/assets/js/main.js') }}"></script>

</body>

</html>
