<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Giradia - Internet Cepat & Aman</title>
    <meta content="Melayani Internet Cepat, Aman & Terpercaya" name="description">
    <meta
        content="ISP, Giradia, Internet, Paket Internet, Internet Murah, Wifi, Wifi Murah, Internet Service Provider, Indonesia, Surabaya"
        name="keywords">

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets') }}/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets') }}/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets') }}/favicon/favicon-16x16.png">
    <link rel="manifest" href="{{ asset('assets') }}/favicon/site.webmanifest">
    <!-- Bootstrap -->
    <link href="{{ asset('assets/user') }}/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- tobii css -->
    <link href="{{ asset('assets/user') }}/css/tobii.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons -->
    <link href="{{ asset('assets/user') }}/css/materialdesignicons.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v3.0.6/css/line.css">
    <!-- Slider -->
    <link rel="stylesheet" href="{{ asset('assets/user') }}/css/tiny-slider.css" />
    <!-- Main Css -->
    <link href="{{ asset('assets/user') }}/css/style.min.css" rel="stylesheet" type="text/css" id="theme-opt" />
    <link href="{{ asset('assets/user') }}/css/colors/default.css" rel="stylesheet" id="color-opt">
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <!--<meta name="propeller" content="6e9d93e6db565620f7a0627a4750e125">-->
    <!--<script>(function(s,u,z,p){s.src=u,s.setAttribute('data-zone',z),p.appendChild(s);})(document.createElement('script'),'https://inklinkor.com/tag.min.js',5009327,document.body||document.documentElement)</script>-->
    @livewireStyles
    @yield('styles')
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6144629100750569"
     crossorigin="anonymous"></script>
</head>

<body>
    <!--end header-->
    @yield('content')
    @livewire('main.components.footer')

    <a href="#" onclick="topFunction()" id="back-to-top" class="back-to-top fs-5"><i data-feather="arrow-up"
            class="align-middle fea icon-sm icons"></i></a>
    <!-- Back to top -->
    @stack('scripts')
    @livewireScripts
    <!-- javascript -->
    <script src="{{ asset('assets/user') }}/js/bootstrap.bundle.min.js"></script>
    <!-- SLIDER -->
    <script src="{{ asset('assets/user') }}/js/tiny-slider.js "></script>
    <!-- tobii js -->
    <script src="{{ asset('assets/user') }}/js/tobii.min.js "></script>
    <!-- Icons -->
    <script src="{{ asset('assets/user') }}/js/feather.min.js"></script>
    <!-- Switcher -->
    <script src="{{ asset('assets/user') }}/js/switcher.js"></script>
    <!-- Main Js -->
    <script src="{{ asset('assets/user') }}/js/plugins.init.js"></script>
    <!--Note: All init js like tiny slider, counter, countdown, maintenance, lightbox, gallery, swiper slider, aos animation etc.-->
    <script src="{{ asset('assets/user') }}/js/app.js"></script>
    <!--Note: All important javascript like page loader, menu, sticky menu, menu-toggler, one page menu etc. -->
</body>

</html>
