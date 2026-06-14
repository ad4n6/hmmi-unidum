<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>
        @isset($pageTitle)
            {{ $pageTitle." | " }}
        @endisset
            {{ strtoupper(getenv('APP_NAME')) }}
  </title>
  <meta name="keywords" content="">

  <meta name="description" content="
        @isset($pageTitle)
            {{ $pageTitle." | " }}
        @endisset
            {{ strtoupper(getenv('APP_NAME')) }}
			">
  <!-- Favicons -->
  <link href="{{ asset('storage/logo/hmmi.png') }}" rel="icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Marcellus:wght@400&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('tema/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('tema/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('tema/assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('tema/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
  <link href="{{ asset('tema/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('tema/assets/css/main.css') }}" rel="stylesheet">

  <!-- =======================================================
  * Template Name: AgriCulture
  * Template URL: https://bootstrapmade.com/agriculture-bootstrap-website-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

{{ $slot }}

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="{{ asset('tema/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('tema/assets/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('tema/assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('tema/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('tema/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>

  <!-- Main JS File -->
  <script src="{{ asset('tema/assets/js/main.js') }}"></script>

</body>

</html>