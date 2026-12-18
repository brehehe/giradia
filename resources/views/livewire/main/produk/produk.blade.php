<div>
    @include('livewire.main.produk.modal')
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
                                                    <a href="/produk/{{ $item->slug }}/{{ $result->slug }}"
                                                        class="sub-menu-item">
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
                </div>
            </div>
        </header>
        <!-- Hero Start -->
        <section class="border-bottom vh-100 d-flex align-items-center justify-content-center position-relative"
            id="home">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-7">
                        <div class="mt-4 title-heading">
                            <span class="mb-2 badge rounded-pill bg-soft-primary">Layanan</span>
                            <h1 class="mb-3 heading">{{ $detail->text }}</h1>
                            <p class="para-desc text-muted">{{ $detail->deskripsi }}</p>
                            <div class="mt-4">
                                <a href="#harga" class="rounded btn btn-outline-primary">Cek Harga <i
                                        class="fa-light fa-arrow-down ms-2"></i></a>
                            </div>
                        </div>
                    </div>
                    <!--end col-->
                    <div class="pt-2 mt-4 col-lg-6 col-md-5 mt-sm-0 pt-sm-0">
                        <div class="position-relative">
                            <img src="{{ asset('assets/user/images/hosting/vps.png') }}"
                                class="mx-auto rounded img-fluid d-block" alt="">
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->
            </div>
            <!--end container-->
        </section>
        <!--end section-->
        <!-- Hero End -->
        <!-- Feature Start -->
        <section class="section"
            style="background: url({{ asset('assets/main/images/real/build.png') }}) bottom no-repeat;">
            <div class="container" id="harga">
                <div class="row justify-content-center">
                    <div class="text-center col-12">
                        <div class="pb-2 mb-4 section-title">
                            <h4 class="mb-2 title">{{ $detail->name }}</h4>
                            <p class="mx-auto mb-0 text-muted para-desc">Pilih paket {{ $detail->name }} sesuai dengan
                                kebutuhan Anda
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row g-2">
                    @foreach ($paketwifi as $item)
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="border-0 rounded shadow card pricing-rates business-rate bg-light">
                                <div class="card-body">
                                    <h6 class="mb-4 title fw-bold text-uppercase text-primary">
                                        {{ $item->nama_paket }}
                                    </h6>
                                    <div class="mb-4 text-center">
                                        <span class="mb-0 h4 fw-bold">{{ currency_IDR($item->harga) }}</span>
                                        <br>
                                        <span class="mb-1">/Bulan</span>
                                    </div>
                                    <ul class="mb-4 list-unstyled ps-0">
                                        @foreach ($detailpaket->where('package_id', $item->id)->whereNotNull('fitur')->take('3')
    as $result)
                                            <li class="mb-0 fs-normal">
                                                <span class="text-primary h5 me-2"><i
                                                        class="align-middle uil uil-check-circle"></i></span>
                                                {{ $result->fitur }}
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <ul class="nav nav-pills nav-justified flex-column flex-sm-row"
                                                id="pills-tab" role="tablist">
                                                <li class="nav-item">
                                                    <a href="https://wa.me/6282230304946?text=Saya%20ingin%20memesan%0ANama%20Paket%20%3A%20{{ $item->nama_paket }}%0AHarga%20%3A%20{{ currency_IDR($item->harga) }}%2Fbulan%0AIsi%20Data%20Anda%20Dibawah%20Ini%0ANama%20Lengkap%20%3A%20%0AAlamat%20%3A%20%0AKota%20%3A%20%0ANo%20Telp%20%3A%20%0AEmail%20%3A%20" class="btn btn-primary w-100"> Pesan
                                                        Paket </a>
                                                </li>
                                                <!--end nav item-->

                                                <li class="nav-item">
                                                    <a href="javascript:void(0)" wire:click="view({{ $item->id }})"
                                                        data-bs-toggle="modal" data-bs-target="#view"
                                                        class="btn btn-success w-100"><i class="fa fa-shop"></i>
                                                        Detail Paket</a>
                                                </li>
                                                <!--end nav item-->
                                            </ul>
                                            <!--end nav pills-->
                                        </div>
                                        <!--end col-->
                                    </div>
                                    <!--end row-->
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
</div>
