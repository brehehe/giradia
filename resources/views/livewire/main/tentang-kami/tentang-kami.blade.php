<div>
    <header id="topnav" class="defaultscroll sticky">
        <div class="container">
            <!-- Logo container-->
            <a class="logo" href="/">
                <span class="logo-light-mode">
                    <img src="{{ asset('assets/user') }}/img/aaa.png" class="l-dark" height="30" alt="">
                    <img src="{{ asset('assets/user') }}/img/aaa-putih.png" class="l-light" height="30" alt="">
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
            </div>
            <!--end navigation-->
        </div>
        <!--end container-->
    </header>
    <!--end header-->
    <!-- Navbar End -->

    <!-- Hero Start -->
    <section class="bg-half-260 bg-primary d-table w-100"
        style="background-image: url('{{ asset('assets/user/img/a.jpg') }}');">
        <!-- <div class="bg-overlay"></div> -->
    </section>
    <!--end section-->
    <!-- Hero End -->

    <section class="section"
        style="background: url({{ asset('assets/main/images/real/build.png') }}) bottom no-repeat;">
        <div class="container">
            <div class="row">
                <div class="bg-white rounded shadow">
                    <div class="py-5 text-center border-bottom">
                        <img src="{{ asset('assets/user/img/logo.png') }}"
                            class="mx-auto avatar avatar-medium rounded-circle d-block" alt="">
                        <h5 class="mt-3 mb-0">Giradia</h5>
                        <p class="mb-0 ">Internet Service Provider</p>
                    </div>
                    <div class="p-4">
                        <h5>Company Details :</h5>
                        <ul class="mb-4 list-unstyled">
                            <li class="h6"><i data-feather="map-pin"
                                    class="fea icon-sm text-warning me-3"></i><span class="">Location
                                    :</span> Surabaya</li>
                            <li class="h6"><i data-feather="link"
                                    class="fea icon-sm text-warning me-3"></i><span class="">Company
                                    :</span> giradia.id</li>
                        </ul>
                    </div>
                </div>
                <div class="pt-2 mt-4">
                    <h4>Tentang Kami :</h4>
                    <p class="text-muted ">
                        Giradia adalah salah satu perusahaan Internet Service Provider (ISP) terkemuka di Indonesia
                        dengan komitmen kuat untuk membangun infrastruktur modern untuk mengurangi kesenjangan
                        digital antara Indonesia dan negara berkembang lainnya. Giradia berkomitmen untuk terus
                        menyediakan layanan Internet terbaik bagi masyarakat jawa timur khususnya dan seluruh
                        Indonesia pada umumnya.
                    </p>
                    <p class="text-muted ">
                        Semakin pesatnya teknologi internet tidak sedikit situs - situs negatif yang akan sangat
                        mempengaruhi generasi penerus bangsa sehingga tidak menutup kemungkinan internet tidak akan
                        menjadi manfaat tapi akan menjadi musibah atau merosotnya akhlak seluruh generasi.
                    </p>
                    <p class="text-muted mb-0">Untuk mengantisipasi adanya hal negatif yang ditimbulkan dari
                        teknologi internet Giradia hadir dengan smart controlnya guna menjadi filter sehingga
                        internet yang distribusi oleh masyarakat yang menjadi konsumen Giradia akan mendapatkan
                        manfaat internet sehat dan positif sehingga manfaat teknologi internet untuk membangun
                        generasi sehat dan cerdas dapat tercapai secara optimal.
                    </p>

                    <h4 class="mt-lg-5 mt-4">Nilai :</h4>
                    <p class="text-muted mb-0">
                        Peningkatan pelayanan yang cepat dan cerdas, merangkul dan mendorong perubahan, membangun
                        semangat tim yang positif dan komunikasi terbuka, inovatif dan berpikiran terbuka,
                        antusiasme, rendah hati dan penuh integritas. Giradia Connecting Unlimited.
                    </p>
                </div>
                <div class="pt-2 mt-4 map">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.297772658946!2d112.80238821465841!3d-7.320410374016801!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fb7fdf043549%3A0x92cbf84aa95a8d5c!2sGiradia!5e0!3m2!1sid!2sid!4v1639026978545!5m2!1sid!2sid"
                        style="border:0" class="rounded" allowfullscreen=""></iframe>
                </div>

            </div>
            <div class="row">
                <div class="col-6">
                    <h4 class="mt-lg-5 mt-4">Visi :</h4>
                    <p class="text-muted mb-0">
                        1. Menjaga seluruh Generasi dari pengaruh negatif Internet,
                    </p>
                    <p class="text-muted mb-0">
                        2. Menjadikan generasi masa depan yang kreatif, inovatif dan amanah.
                    </p>
                </div>
                <div class="col-6">
                    <h4 class="mt-lg-5 mt-4">Misi :</h4>
                    <p class="text-muted mb-0">
                        1. Dapat menjadi konsultan pribadi Customer Giradia dalam menggunakan internet Cerdas.
                    </p>
                    <p class="text-muted mb-0">
                        2. Menjadi partner dan mitra bisnis yang sukses.
                    </p>
                    <p class=text-muted "mb-0">
                        3. Membantu peningkatan ekonomi dan memajukan usaha Customer.
                    </p>
                </div>
            </div>

        </div>

        <div class="container mt-100 mt-60">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="section-title text-center mb-4 pb-2">
                        <h4 class="title mb-4">Motto</h4>
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->

            <div class="row">
                <div class="col-md-4 mt-4 pt-2">
                    <div
                        class="card features feature-clean work-process bg-transparent process-arrow border-0 text-center">
                        <div class="card-body">
                            <h5 class="text-dark">Cheaper</h5>
                        </div>
                    </div>
                </div>
                <!--end col-->


                <div class="col-md-4 mt-md-5 pt-md-3 mt-4 pt-2">
                    <div
                        class="card features feature-clean work-process bg-transparent process-arrow border-0 text-center">
                        <div class="card-body">
                            <h5 class="text-dark">Better</h5>
                        </div>
                    </div>
                </div>
                <!--end col-->

                <div class="col-md-4 mt-md-5 pt-md-5 mt-4 pt-2">
                    <div
                        class="card features feature-clean work-process bg-transparent d-none-arrow border-0 text-center">
                        <div class="card-body">
                            <h5 class="text-dark">Faster</h5>
                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!--end container-->


    </section>

</div>
