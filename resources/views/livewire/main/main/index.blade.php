<div>
    @include('livewire.main.main.modal')
    <div wire:ignore>
        <!-- Loader -->
        {{-- <div id="preloader">
            <div id="status">
                <div class="spinner">
                    <div class="double-bounce1"></div>
                    <div class="double-bounce2"></div>
                </div>
            </div>
        </div> --}}
        <!-- Loader -->
        <!-- Navbar End -->
        <header id="topnav" class="sticky defaultscroll">
            <div class="container">
                <!-- Logo container-->
                <a class="logo" href="index.html">
                    <span class="logo-light-mode">
                        <img src="{{ asset('assets/user') }}/img/aaa.png" class="l-dark" height="30" alt="">
                        <img src="{{ asset('assets/user') }}/img/aaa-putih.png" class="l-light" height="30"
                            alt="">
                    </span>
                    <img src="{{ asset('assets/user') }}/img/aaa-putih.png" height="30" class="logo-dark-mode" alt="">
                </a>

                <!-- End Logo container-->
                <div class="menu-extras">
                    <div class="menu-item">
                        <!-- Mobile menu toggle-->
                        <a class="navbar-toggle" id="isToggle" onclick="toggleMenu()">
                            <div class="lines">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </a>
                        <!-- End mobile menu toggle-->
                    </div>
                </div>

                <div id="navigation">
                    <!-- Navigation Menu-->
                    <ul class="navigation-menu nav-light">
                        <li><a href="/" class="sub-menu-item {{ Request::is('main') ? 'active' : '' }}">Home</a></li>
                        <li class="has-submenu parent-parent-menu-item">
                            <a href="javascript:void(0)">Produk</a><span class="menu-arrow"></span>
                            <ul class="submenu">
                                @foreach ($category as $item)
                                    <li class="has-submenu parent-menu-item"><a href="javascript:void(0)">
                                            {{ $item->name }}
                                        </a><span class="submenu-arrow"></span>
                                        <ul class="submenu">
                                            @foreach ($subcategory->where('category_id', $item->id) as $result)
                                                <li>
                                                    <a href="/produk/{{ $item->slug }}/{{ $result->slug }}" class="sub-menu-item">
                                                        {{ $result->name }}</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                        <li><a href="/portfolio"
                                class="sub-menu-item {{ Request::is('portfolio/') ? 'active' : '' }}">Portfolio</a>
                        </li>
                        <li>
                            <a href="/tentang-kami"
                                class="sub-menu-item {{ Request::is('tentang-kami/') ? 'active' : '' }}">
                                Tentang Kami
                            </a>
                        </li>
                    </ul>
                    <!--end navigation menu-->
                </div>
                <!--end navigation-->
            </div>
            <!--end container-->
        </header>
        <!-- Hero Start -->
        <section class="bg-half-260 bg-primary d-table w-100"
            style="background: url('assets/user/images/software/bg.png') center center;">
            <div class="bg-overlay"></div>
            <div class="container">
                <div class="mt-5 row align-items-center position-relative" style="z-index: 1;">
                    <div class="col-lg-6 col-md-12">
                        <div class="mt-4 text-center title-heading text-lg-start">
                            <h1 class="mb-3 text-white heading title-dark">Melayani Internet Cepat, Aman & Terpercaya
                            </h1>
                            <p class="para-desc text-white-50">Dengan Giradia semua keinginan anda terpenuhi.</p>
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->
            </div>
            <!--end container-->
        </section>
        <!--end section-->
        <div class="position-relative">
            <div class="overflow-hidden text-white shape">
                <svg viewBox="0 0 2880 250" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M720 125L2160 0H2880V250H0V125H720Z" fill="currentColor"></path>
                </svg>
            </div>
        </div>

        <!-- Section Start -->
        <section class="pt-5 section pt-md-4">
            <!-- Start Features -->
            <div class="container">
                <div class="row justify-content-center">
                    <div class="text-center col-12">
                        <div class="pb-2 mb-4 section-title">
                            <h4 class="title">Kelebihan</h4>
                            <p class="mx-auto mb-0 text-muted para-desc">Kelebihan Internet yang ada pada<span
                                    class="text-primary fw-bold"> Giradia</span></p>
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->

                <div class="row">
                    @foreach ($advantages as $item)
                        <div class="mt-5 col-md-4 col-12">
                            <div class="text-center features">
                                <div class="image position-relative d-inline-block">
                                    <img src="{{ asset('storage/' . $item->gambar) }}" class="img-fluid d-block"
                                        alt="">
                                </div>

                                <div class="mt-4 content">
                                    <h5>{{ $item->title }}</h5>
                                    <p class="mb-0 text-muted">{{ $item->body }}</p>
                                </div>
                            </div>
                        </div>
                        <!--end col-->
                    @endforeach
                </div>
                <!--end row-->
            </div>
            <!--end container-->
            <!-- End Features -->
        </section>
        <!--end section-->

        <section class="section mt-0 mt-md-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 text-center">
                        <div class="section-title mb-4 pb-2">
                            <h4 class="title mb-4">Our Client</h4>
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->

                <div class="row">
                    <div class="col-12">
                        <div class="tiny-four-item">
                            @foreach ($page as $item)
                                @if ($item->pages == 'Client')
                                    <div class="tiny-slide">
                                        <a href="javascript::void(0)" class="customer-testi">
                                            <center>
                                                <img src="{{ asset('storage/' . $item->gambar) }}"
                                                    class="img-fluid" style="max-width: 100%; height: 100px;"
                                                    alt="">
                                            </center>
                                        </a>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->
            </div>
            <!--end container-->
        </section>

        <section class="pt-5 section pt-md-4">
            <div class="container mt-100 mt-60">
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-12">
                        <div class="sticky-bar">
                            <div class="pb-2 mb-4 text-center section-title text-lg-start mb-lg-0 pb-lg-0">
                                <h4 class="mb-4 title">Fitur</h4>
                                <p class="mx-auto mb-0 text-muted para-desc">Berbagai Fitur Yang <span
                                        class="text-primary fw-bold">Giradia</span> Berikan</p>
                                <img loading="lazy" src="{{ asset('assets/main/img/features.png') }}"
                                    class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                    <!--end col-->

                    <div class="col-lg-8 col-12">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="row">
                                    @foreach ($features as $item)
                                        @if ($loop->even)
                                            <div class="pt-2 mt-4 col-12">
                                                <div
                                                    class="p-4 overflow-hidden border-0 rounded card features fea-primary bg-light position-relative">
                                                    <div class="p-0 card-body content">
                                                        <p class="mb-0 para text-muted"><b>{{ $item->title }}</b>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        <!--end col-->
                                    @endforeach
                                </div>
                                <!--end row-->
                            </div>
                            <!--end col-->

                            <div class="col-md-6">
                                <div class="row">
                                    @foreach ($features as $item)
                                        @if ($loop->odd)
                                            <div class="pt-2 mt-4 col-12">
                                                <div
                                                    class="p-4 overflow-hidden border-0 rounded card features fea-primary bg-light position-relative">
                                                    <div class="p-0 card-body content">
                                                        <p class="mb-0 para text-muted"><b>{{ $item->title }}</b>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        <!--end col-->
                                    @endforeach
                                    <div class="pt-2 mt-4 text-center col-12 text-md-start">
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                            </div>
                            <!--end col-->
                        </div>
                        <!--end row-->
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->
            </div>
            <!--end container-->
            <!-- End Testimonial -->
        </section>
        <!--end section-->

        <section class="pt-5 section pt-md-4">
            <!-- Start Features -->
            <div class="container">
                <div class="row justify-content-center">
                    <div class="text-center col-12">
                        <div class="pb-2 mb-4 section-title">
                            <h4 class="title">Coverage Area <span class="text-primary fw-bold">Giradia</span>
                            </h4>
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->

                <div class="pt-4 mt-5 row justify-content-center">
                    <img loading="lazy" src="{{ asset('assets/images/GIRADIA-MAP.png') }}" class="img-fluid"
                        alt="">
                    <!--end col-->
                </div>
                <!--end row-->
            </div>
            <!--end container-->
            <!-- End Features -->

        </section>

        <!-- Partners start -->
        <section class="section mt-0 mt-md-5"
            style="background: url('assets/user/images/real/build.png') bottom no-repeat;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 text-center">
                        <div class="section-title mb-4 pb-2">
                            <h4 class="title mb-4">Our Partner</h4>
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->

                <div class="row justify-content-center">
                    @foreach ($page as $item)
                        @if ($item->pages == 'Partner')
                            <div class="col-lg-2 col-md-4 col-6 text-center mt-4 pt-2">
                                <img src="{{ asset('storage/' . $item->gambar) }}" style="width: 150px; height: 50px"
                                    class="avatar avatar-ex-lg" alt="">
                            </div>
                            <!--end col-->
                        @endif
                    @endforeach

                </div>
                <!--end row-->
            </div>
            <!--end container-->
        </section>
        <!--end section-->
        <!-- Partners End -->
    </div>
</div>
