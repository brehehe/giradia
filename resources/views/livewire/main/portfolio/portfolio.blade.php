<div>
    <div wire:ignore>
        <header id="topnav" class="sticky defaultscroll">
            <div class="container">
                <a class="logo" href="/">
                    <img src="{{ asset('assets/user/img/aaa.png') }}" style="width: 97px; height: 30px"
                        class="logo-light-mode" alt="">
                    <img src="{{ asset('assets/user/img/aaa-putih.png') }}" style="width: 97px; height: 30px"
                        class="logo-dark-mode" alt="">
                </a>
                <div class="menu-extras">
                    <div class="menu-item">
                        <a class="navbar-toggle" id="isToggle" onclick="toggleMenu()">
                            <div class="lines">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </a>
                    </div>
                </div>
                <div id="navigation">
                    <ul class="navigation-menu">
                        <li>
                            <a href="/" class="sub-menu-item {{ Request::is('main') ? 'active' : '' }}">
                                Home
                            </a>
                        </li>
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
                        <li>
                            <a href="/portfolio" class="sub-menu-item {{ Request::is('portfolio/') ? 'active' : '' }}">
                                Portfolio
                            </a>
                        </li>
                        <li>
                            <a href="/tentang-kami" class="sub-menu-item {{ Request::is('tentang-kami/') ? 'active' : '' }}">
                                Tentang Kami
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <section class="border-bottom vh-100 d-flex align-items-center justify-content-center position-relative"
            id="home">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-7" data-groups='["youtobe"]'>
                        <div class="mt-4 title-heading">
                            <span class="mb-2 badge rounded-pill bg-soft-primary">Portfolio</span>
                            <h1 class="mb-3 heading">Portfolio Kegiatan Yang Ada</h1>
                            <p class="para-desc text-muted"></p>
                            <div class="mt-4">
                                <a href="#portfolio" class="rounded btn btn-outline-primary">Cek Portfolio <i
                                        class="fa-light fa-arrow-down ms-2"></i></a>
                            </div>
                        </div>
                    </div>
                    <!--end col-->
                    <div class="pt-2 mt-4 col-lg-6 col-md-5 mt-sm-0 pt-sm-0">
                        <div class="position-relative">
                            <img src="{{ asset('assets/user/images/integration/hero.png') }}"
                                class="mx-auto rounded img-fluid d-block" alt="">
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->
            </div>
            <!--end container-->
        </section>
        <!-- About Start -->
        <section class="section" id="portfolio"
            style="background: url({{ asset('assets/main/images/real/build.png') }}) bottom no-repeat;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="mb-4 col-12 filters-group-wrap">
                        <div class="filters-group">
                            <ul class="mb-0 text-center container-filter list-inline filter-options">
                                <li class="border rounded list-inline-item categories-name text-dark active"
                                    data-group="all">All</li>
                                @foreach ($filter as $item)
                                    <li class="border rounded list-inline-item categories-name text-dark"
                                        data-group="{{ $item->slug }}">
                                        {{ $item->category }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->

                <div id="grid" class="row">
                    @foreach ($foto as $item)
                        <div class="col-lg-4 col-md-6 col-12 spacing picture-item"
                            data-groups='["{{ $item->filter->slug }}"]'>
                            <div
                                class="overflow-hidden border-0 rounded card work-container work-modern position-relative d-block">
                                <div class="p-0 card-body">
                                    <img src="{{ asset('storage/' . $item->gambar) }}" class="img-fluid"
                                        alt="work-image">
                                    <div class="overlay-work bg-dark"></div>
                                    <div class="content">
                                        <h5 class="mb-1"><a href="portfolio-detail-one.html"
                                                class="text-white title">{{ $item->nama_kegiatan }}</a></h5>
                                        <h6 class="mb-0 text-light tag">{{ $item->filter->category }}</h6>
                                    </div>
                                    <div class="text-center icons">
                                        <a href="{{ asset('storage/' . $item->gambar) }}"
                                            class="bg-white text-primary work-icon d-inline-block rounded-pill lightbox"><i
                                                data-feather="camera" class="fea icon-sm image-icon"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <!--end col-->
                </div>
                <!--end row-->
            </div>
            <!--end container-->
        </section>
        <!--end section-->
        <!-- About End -->
        <!--end section-->
    </div>
    {{-- Be like water. --}}
</div>
@push('scripts')
    <script src="{{ asset('assets') }}/user/js/shuffle.min.js"></script>
@endpush
