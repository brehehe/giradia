<div>
    @include('livewire.main.main.modal')
    <div wire:ignore>
        <header id="header" class="header fixed-top">
            <div class="container-fluid container-xl d-flex align-items-center justify-content-between">
                <a href="/" class="logo d-flex align-items-center">
                    <img loading="lazy" src="{{ asset('assets/logo.png') }}" alt="Logo">
                    <span>Giradia</span>
                </a>
                <nav id="navbar" class="navbar">
                    <ul>
                        <li><a class="nav-link scrollto active" href="#hero">Beranda</a></li>
                        <li><a class="nav-link scrollto" href="#values">Kelebihan</a></li>
                        <li><a class="nav-link scrollto" href="#prices">Paket</a></li>
                        <li><a class="nav-link scrollto" href="#features">Fitur</a></li>
                        <li><a class="nav-link scrollto" href="#wilayah">Wilayah</a></li>
                    </ul>
                    <i class="bi bi-list mobile-nav-toggle"></i>
                </nav>
            </div>
        </header>
        <section id="hero" class="hero d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 d-flex flex-column justify-content-center">
                        <h1 data-aos="fade-up">Melayani Internet Cepat, Aman & Terpercaya</h1>
                        <h2 data-aos="fade-up" data-aos-delay="400">Dengan Giradia semua keinginan anda terpenuhi.</h2>
                    </div>
                    <div class="col-lg-6 hero-img" data-aos="zoom-in" data-aos-delay="200">
                        <img loading="lazy" src="{{ asset('assets/main/img/hero-img.png') }}"
                            class="img-fluid animated" alt="">
                    </div>
                </div>
            </div>
        </section>
        <main id="main">
            <section id="values" class="values">
                <div class="container" data-aos="fade-up">
                    <header class="section-header">
                        <h2>Our Values</h2>
                        <p>Kelebihan Internet Giradia</p>
                    </header>
                    <div class="row">
                        @foreach ($advantages as $result)
                            <div class="mt-4 col-lg-4 mt-lg-0">
                                <div class="box" data-aos="fade-up" data-aos-delay="200">
                                    <img loading="lazy" src="{{ asset('storage/' . $result->gambar) }}"
                                        class="img-fluid" alt="">
                                    <h3>{{ $result->title }}</h3>
                                    <p>{!! $result->body !!}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
            <section id="prices" class="pricing">
                <div class="container" data-aos="fade-up">
                    <header class="section-header">
                        <h2>Paket Giradia</h2>
                        <p>Residential</p>
                    </header>
                    <div class="row gy-4" data-aos="fade-left">
                        @foreach ($paketwifi->where('tipe', 'Residential') as $result)
                            @if ($result->where('tipe', 'Residential')->count() == 1)
                                <div class="col-lg-12 col-md-12">
                                    <div class="box">
                                        <div class="row">
                                            <div class="col-lg-6 col-12">
                                                <h3 style="color: #07d5c0;">{{ $result->nama_paket }}</h3>
                                                <div class="price">
                                                    <sup>Rp</sup>@currency_main($result->harga)<span> / bulan</span>
                                                </div>
                                                <img loading="lazy" src="{{ asset('storage/' . $result->gambar) }}"
                                                    class="img-fluid" style="height: 200px;" alt="">
                                            </div>
                                            <div class="col-lg-6 col-12">
                                                <div class="row">
                                                    <div class="col-lg-6 col-12">
                                                        <h3 style="color: black;">Features</h3>
                                                        @if ($result->detail->whereNotNull('fitur')->count())
                                                            <ul>
                                                                @foreach ($result->detail->whereNotNull('fitur') as $data)
                                                                    <li>{{ $data->fitur }}</li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            -
                                                        @endif
                                                    </div>
                                                    <div class="col-lg-6 col-12">
                                                        <h3 style="color: black;">Add-ons</h3>
                                                        @if ($result->detail->whereNotNull('addons')->count())
                                                            <ul>
                                                                @foreach ($result->detail->whereNotNull('addons') as $data)
                                                                    <li>{{ $data->addons }}</li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            -
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="javascript:void(0)" wire:click="modal({{ $result->id }})"
                                            data-bs-toggle="modal" data-bs-target="#modal" class="btn-buy w-100">Pesan
                                            Paket <i class="ml-1 bi bi-check2-circle"></i></a>
                                    </div>
                                </div>
                            @else
                                <div class="col-lg-4 col-md-6">
                                    <div class="box"
                                        style="padding-top: 20px;padding-right: 20px;padding-bottom: 20px;padding-left: 20px;">
                                        <div class="accordion" id="accordionStyle-{{ $result->id }}">
                                            <div class="accordion-item" style="border: initial;">
                                                <div id="collapseMain-{{ $result->id }}"
                                                    class="accordion-collapse collapse show"
                                                    data-bs-parent="#accordionStyle-{{ $result->id }}">
                                                    <h3 style="color: #07d5c0;font-size: 16px">
                                                        {{ $result->nama_paket }}</h3>
                                                    <div class="price">
                                                        <sup>Rp</sup>@currency_main($result->harga)<span> / bulan</span>
                                                    </div>
                                                    <img loading="lazy"
                                                        src="{{ asset('storage/' . $result->gambar) }}"
                                                        class="img-fluid" style="height: 200px;">
                                                    <ul>
                                                        @foreach ($result->detail->take(4) as $data)
                                                            <li style="font-size: 14px;">{{ $data->fitur }}</li>
                                                        @endforeach
                                                    </ul>
                                                    <a href="javascript:void(0)"
                                                        wire:click="modal({{ $result->id }})" data-bs-toggle="modal"
                                                        data-bs-target="#modal" class="btn-buy w-100">Pesan Paket <i
                                                            class="ml-1 bi bi-check2-circle"></i></a>
                                                    <div class="border-top"
                                                        style="margin-top: 15px;margin-bottom: 15px;"></div>
                                                    <a href="javascript:void(0)" data-bs-toggle="collapse"
                                                        data-bs-target="#collapseDetail-{{ $result->id }}"
                                                        class="text-decoration-none"
                                                        style="color: black;font-size: 14px;">
                                                        <div class="row">
                                                            <div class="col-10" style="text-align: left;">
                                                                Lihat Selengkapnya
                                                            </div>
                                                            <div class="col-2">
                                                                <i class="bi bi-arrow-right"></i>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="accordion-item" style="border: initial;">
                                                <div id="collapseDetail-{{ $result->id }}"
                                                    class="accordion-collapse collapse"
                                                    data-bs-parent="#accordionStyle-{{ $result->id }}">
                                                    <a href="javascript:void(0)" data-bs-toggle="collapse"
                                                        data-bs-target="#collapseMain-{{ $result->id }}"
                                                        class="text-decoration-none"
                                                        style="color: black;font-size: 14px;">
                                                        <div class="row">
                                                            <div class="col-2" style="text-align: left;">
                                                                <i class="bi bi-arrow-left"></i>
                                                            </div>
                                                            <div class="col-10" style="text-align: left;">
                                                                Kembali
                                                            </div>
                                                        </div>
                                                    </a>
                                                    <div class="border-top"
                                                        style="margin-top: 15px;margin-bottom: 15px;"></div>
                                                    <h3 style="color: black;font-size: 14px;">Features</h3>
                                                    <ul>
                                                        @foreach ($result->detail as $data)
                                                            <li style="font-size: 14px;">{{ $data->fitur }}</li>
                                                        @endforeach
                                                    </ul>
                                                    <h3 style="color: black;font-size: 14px;">Add-ons</h3>
                                                    -
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                <div class="container" data-aos="fade-up">
                    <header class="section-header" style="padding-top: 30px">
                        <p>Corporate</p>
                    </header>
                    <div class="row gy-4" data-aos="fade-left">
                        @foreach ($paketwifi->where('tipe', 'Corporate') as $result)
                            @if ($result->where('tipe', 'Corporate')->count() == 1)
                                <div class="col-lg-12 col-md-12">
                                    <div class="box">
                                        <div class="row">
                                            <div class="col-lg-6 col-12">
                                                <h3 style="color: #07d5c0;">{{ $result->nama_paket }}</h3>
                                                <div class="price">
                                                    <sup>Rp</sup>@currency_main($result->harga)<span> / bulan</span>
                                                </div>
                                                <img loading="lazy" src="{{ asset('storage/' . $result->gambar) }}"
                                                    class="img-fluid" style="height: 200px;" alt="">
                                            </div>
                                            <div class="col-lg-6 col-12">
                                                <div class="row">
                                                    <div class="col-lg-6 col-12">
                                                        <h3 style="color: black;">Features</h3>
                                                        @if ($result->detail->whereNotNull('fitur')->count())
                                                            <ul>
                                                                @foreach ($result->detail->whereNotNull('fitur') as $data)
                                                                    <li>{{ $data->fitur }}</li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            -
                                                        @endif
                                                    </div>
                                                    <div class="col-lg-6 col-12">
                                                        <h3 style="color: black;">Add-ons</h3>
                                                        @if ($result->detail->whereNotNull('addons')->count())
                                                            <ul>
                                                                @foreach ($result->detail->whereNotNull('addons') as $data)
                                                                    <li>{{ $data->addons }}</li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            -
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="javascript:void(0)" wire:click="modal({{ $result->id }})"
                                            data-bs-toggle="modal" data-bs-target="#modal" class="btn-buy w-100">Pesan
                                            Paket <i class="ml-1 bi bi-check2-circle"></i></a>
                                    </div>
                                </div>
                            @else
                                <div class="col-lg-4 col-md-6">
                                    <div class="box"
                                        style="padding-top: 20px;padding-right: 20px;padding-bottom: 20px;padding-left: 20px;">
                                        <div class="accordion" id="accordionStyle-{{ $result->id }}">
                                            <div class="accordion-item" style="border: initial;">
                                                <div id="collapseMain-{{ $result->id }}"
                                                    class="accordion-collapse collapse show"
                                                    data-bs-parent="#accordionStyle-{{ $result->id }}">
                                                    <h3 style="color: #07d5c0;font-size: 16px">
                                                        {{ $result->nama_paket }}</h3>
                                                    <div class="price">
                                                        <sup>Rp</sup>@currency_main($result->harga)<span> / bulan</span>
                                                    </div>
                                                    <img loading="lazy"
                                                        src="{{ asset('storage/' . $result->gambar) }}"
                                                        class="img-fluid" style="height: 200px;">
                                                    <ul>
                                                        @foreach ($result->detail->take(4) as $data)
                                                            <li style="font-size: 14px;">{{ $data->fitur }}</li>
                                                        @endforeach
                                                    </ul>
                                                    <a href="javascript:void(0)"
                                                        wire:click="modal({{ $result->id }})" data-bs-toggle="modal"
                                                        data-bs-target="#modal" class="btn-buy w-100">Pesan Paket <i
                                                            class="ml-1 bi bi-check2-circle"></i></a>
                                                    <div class="border-top"
                                                        style="margin-top: 15px;margin-bottom: 15px;"></div>
                                                    <a href="javascript:void(0)" data-bs-toggle="collapse"
                                                        data-bs-target="#collapseDetail-{{ $result->id }}"
                                                        class="text-decoration-none"
                                                        style="color: black;font-size: 14px;">
                                                        <div class="row">
                                                            <div class="col-10" style="text-align: left;">
                                                                Lihat Selengkapnya
                                                            </div>
                                                            <div class="col-2">
                                                                <i class="bi bi-arrow-right"></i>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="accordion-item" style="border: initial;">
                                                <div id="collapseDetail-{{ $result->id }}"
                                                    class="accordion-collapse collapse"
                                                    data-bs-parent="#accordionStyle-{{ $result->id }}">
                                                    <a href="javascript:void(0)" data-bs-toggle="collapse"
                                                        data-bs-target="#collapseMain-{{ $result->id }}"
                                                        class="text-decoration-none"
                                                        style="color: black;font-size: 14px;">
                                                        <div class="row">
                                                            <div class="col-2" style="text-align: left;">
                                                                <i class="bi bi-arrow-left"></i>
                                                            </div>
                                                            <div class="col-10" style="text-align: left;">
                                                                Kembali
                                                            </div>
                                                        </div>
                                                    </a>
                                                    <div class="border-top"
                                                        style="margin-top: 15px;margin-bottom: 15px;"></div>
                                                    <h3 style="color: black;font-size: 14px;">Features</h3>
                                                    <ul>
                                                        @foreach ($result->detail as $data)
                                                            <li style="font-size: 14px;">{{ $data->fitur }}</li>
                                                        @endforeach
                                                    </ul>
                                                    <h3 style="color: black;font-size: 14px;">Add-ons</h3>
                                                    -
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </section>
            <section id="features" class="features">
                <div class="container" data-aos="fade-up">
                    <header class="section-header">
                        <h2>Fitur</h2>
                        <p>Berbagai Fitur Yang Giradia Berikan</p>
                    </header>
                    <div class="row">
                        <div class="col-lg-6">
                            <img loading="lazy" src="{{ asset('assets/main/img/features.png') }}"
                                class="img-fluid" alt="">
                        </div>
                        <div class="mt-5 col-lg-6 mt-lg-0 d-flex">
                            <div class="row align-self-center gy-4">
                                @foreach ($features as $result)
                                    <div class="col-md-6" data-aos="zoom-out" data-aos-delay="200">
                                        <div class="feature-box d-flex align-items-center">
                                            <i class="bi bi-check"></i>
                                            <h3>{{ $result->title }}</h3>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="wilayah" class="features">
                <div class="container" data-aos="fade-up">
                    <header class="section-header">
                        <h2>Peta</h2>
                        <p>Wilayah Giradia</p>
                    </header>
                    <div class="row">
                        <div class="col-lg-12">
                            <img loading="lazy" src="{{ asset('assets/images/Jawa Timur.png') }}"
                                class="img-fluid" alt="">
                        </div>
                    </div>
                </div>
            </section>
        </main>
        <footer id="footer" class="footer">
            <div class="footer-top"
                style="background: white url({{ asset('assets/images/id.png') }}) no-repeat right top;background-size: contain;">
                <div class="container">
                    <div class="row gy-4">
                        <div class="col-lg-5 col-md-12 footer-info">
                            <div class="logo d-flex align-items-center">
                                <img loading="lazy" src="{{ asset('assets/logo.png') }}" alt="">
                                <span>Giradia</span>
                            </div>
                            <p>{{ $config->deskripsi }}</p>
                            <ul class="mt-4 mb-0 list-unstyled social-icon foot-social-icon">
                                @foreach ($social as $item)
                                    <li class="list-inline-item"><a href="{{ $item->link }}" target="_Blank"
                                            class="rounded"><i data-feather="{{ strtolower($item->sosial_media) }}" class="bi bi-{{ strtolower($item->sosial_media) }}"
                                                style="font-size: 24px"></i></a></li>
                                @endforeach
                            </ul>
                            <!--end icon-->
                        </div>
                        <div class="col-lg-2 col-6 footer-links">
                            <h4>Menu</h4>
                            <ul>
                                <li><i class="bi bi-chevron-right"></i> <a href="#hero">Beranda</a></li>
                                <li><i class="bi bi-chevron-right"></i> <a href="#values">Kelebihan</a></li>
                                <li><i class="bi bi-chevron-right"></i> <a href="#prices">Paket</a></li>
                                <li><i class="bi bi-chevron-right"></i> <a href="#features">Fitur</a></li>
                                <li><i class="bi bi-chevron-right"></i> <a href="#wilayah">Wilayah</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-2 col-6 footer-links">
                            <h4>Kontak Kami</h4>
                            <p>
                                {{ $config->alamat }}
                                @foreach ($kontak as $item)
                                    @if ($item->tipe == 'Kontak')
                                        <br><i class="bi bi-telephone"></i> <a
                                            href="https://api.whatsapp.com/send?phone={{ $item->email }}"
                                            target="_blank">+{{ $item->email }} ({{ $item->nama_bagian }})</a>
                                    @elseif ($item->tipe == 'Email')
                                        <br><i class="bi bi-envelope"></i> <a
                                            href="mailto:{{ $item->email }}">{{ $item->email }}</a><br>
                                    @endif
                                @endforeach
                            </p>
                        </div>
                        <div class="text-center col-lg-3 col-md-12 footer-contact text-md-start">
                            <h4>Maps</h4>
                            <iframe src="{{ $config->maps }}"
                                style="border-radius: 10px;width: 100%;height: 160px;border: initial;box-shadow: 8px 11px 7px 0px #888888;"
                                allowfullscreen="" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="copyright">
                    &copy; Hak Cipta 2021 . <strong><span>Giradia</span></strong>
                </div>
                <div class="credits">
                    Template by <a href="https://bootstrapmade.com/">BootstrapMade</a>
                </div>
            </div>
        </footer>
        <a href="javascript:void(0)" onclick="topFunction()" id="back-to-top"
            class="back-to-top d-flex align-items-center justify-content-center"><i
                class="bi bi-arrow-up-short"></i></a>
        <a href="https://api.whatsapp.com/send?phone={{ $config->no_telp }}&text=Halo%21%20Ada%20Yang%20Bisa%20Kami%20Bantu%20:)"
            target="_blank" class="float-whatsapp d-flex align-items-center justify-content-center"><i
                class="bi bi-whatsapp"></i></a>
    </div>
</div>
