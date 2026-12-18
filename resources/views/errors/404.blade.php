<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Giradia</title>
    <!-- SEO -->
    <link rel="canonical" href="{{ url()->full() }}">
    <meta name="author" content="Giradia">
    <meta name="keywords" content="Giradia, Giradia Internet Service Provider">
    <meta name="description" content="Giradia adalah Sebuah Perusahaan Yang menyediakan Layanan Internet Yang Cepat, Murah">
    <meta name="msapplication-TileImage" content="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <meta property="og:url" content="{{ url()->full() }}">
    <meta property="og:site_name" content="Giradia">
    <meta property="og:title" content="Giradia">
    <meta property="og:type" content="website">
    <meta property="og:description" content="Giradia adalah Sebuah Perusahaan Yang menyediakan Layanan Internet Yang Cepat, Murah">
    <meta property="og:image" itemprop="image" content="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <meta property="og:image:url" content="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <meta property="og:image:secure_url" content="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="300">
    <meta property="og:image:height" content="300">
    <!-- FAVICON -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('assets/favicon/site.webmanifest') }}">
    <!-- CSS -->
    <link href="{{ asset('assets/user/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/user/css/materialdesignicons.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/user/css/tiny-slider.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/user/css/style.min.css') }}" rel="stylesheet" type="text/css" id="theme-opt">
    <link href="{{ asset('assets/user/css/colors/default.css') }}" rel="stylesheet" id="color-opt">
    <!-- CSS Third Party -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v3.0.6/css/line.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v6.0.0-beta2/css/all.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style type="text/css">
    .fs-normal {
        font-size: 14px;
    }

    .footer-py-50 {
        padding: 50px 0;
    }

    .img-tim {
        width: 100%;
        height: 400px;
        object-fit: cover;
    }

    @media only screen and (max-width: 540px) {
        .hero-responsive {
            margin-top: 8rem;
        }
    }

    @media only screen and (max-width: 992px) {
        .text-lg-start {
            text-align: left !important;
        }

        .text-lg-end {
            text-align: right !important;
        }
    }

    @media only screen and (max-width: 576px) {
        .text-sm-center {
            text-align: center !important;
        }
    }

    </style>
    @yield('styles')
    @livewireStyles
</head>

<body>
    <!-- <div id="preloader">
        <div id="status">
            <div class="spinner">
                <div class="double-bounce1"></div>
                <div class="double-bounce2"></div>
            </div>
        </div>
    </div> -->
    <section class="pt-5 d-flex align-items-center section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="text-center col-lg-8 col-md-12">
                    <img src="{{ asset('assets/user/images/404.svg') }}" class="img-fluid" alt="">
                    <div class="mb-4 text-capitalize text-dark error-page">Halaman Tidak Ditemukan</div>
                </div>
            </div>
            <div class="row">
                <div class="text-center col-md-12">
                    <a href="/" class="btn btn-outline-primary"><i class="fa-light fa-house-chimney fa-fw me-1"></i> Beranda</a>
                </div>
            </div>
        </div>
    </section>
    @livewire('main.components.footer')
    <a href="#" onclick="topFunction()" id="back-to-top" class="back-to-top fs-5">
        <i data-feather="arrow-up" class="align-middle fea icon-sm icons"></i>
    </a>
    @livewireScripts
    <!-- Javascript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="{{ asset('assets/user/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/user/js/tiny-slider.js') }}"></script>
    <script src="{{ asset('assets/user/js/feather.min.js') }}"></script>
    <script src="{{ asset('assets/user/js/plugins.init.js') }}"></script>
    <script src="{{ asset('assets/user/js/app.js') }}"></script>
    <script src="{{ asset('assets/user/js/typed.js') }}"></script>
    <script src="{{ asset('assets/user/js/typed.init.js') }}"></script>
    <script>
    </script>
    @stack('scripts')
</body>

</html>
