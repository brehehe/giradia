<div>
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="footer-py-60">
                        <div class="row">
                            <div class="pb-0 mb-0 col-lg-4 col-12 mb-md-4 pb-md-2">
                                <a href="#" class="logo-footer">
                                    <img src="{{ asset('assets/user/img/aaa-putih.png') }}" style="width: 97px; height: 30px" alt="">
                                </a>
                                <p class="mt-4">{{ $config->deskripsi }}</p>
                                <ul class="mt-4 mb-0 list-unstyled social-icon foot-social-icon">
                                    @foreach ($social as $item)
                                        <li class="list-inline-item"><a href="{{ $item->link }}" target="_blank"
                                                class="rounded"><i
                                                    data-feather="{{ strtolower($item->sosial_media) }}"
                                                    class="fea icon-sm fea-social"></i></a></li>
                                    @endforeach
                                </ul>
                                <!--end icon-->
                            </div>
                            <!--end col-->

                            <div class="pt-2 mt-4 col-lg-2 col-md-4 col-12 mt-sm-0 pt-sm-0">
                                <h5 class="footer-head">Menu</h5>
                                <ul class="mt-4 list-unstyled footer-list">
                                    <li><a href="/" class="text-foot"><i class="uil uil-angle-right-b me-1"></i>
                                            Home</a></li>
                                    <li><a href="/produk" class="text-foot"><i
                                                class="uil uil-angle-right-b me-1"></i> Produk</a></li>
                                    <li><a href="/portfolio" class="text-foot"><i
                                                class="uil uil-angle-right-b me-1"></i> Portfolio</a></li>
                                    <li><a href="/tentang-kami" class="text-foot"><i
                                                class="uil uil-angle-right-b me-1"></i> Tentang Kami</a></li>
                                </ul>
                            </div>
                            <!--end col-->

                            <div class="pt-2 mt-4 col-lg-3 col-md-4 col-12 mt-sm-0 pt-sm-0">
                                <h5 class="footer-head">Kontak Kami</h5>

                                <ul class="mt-2 list-unstyled footer-list">
                                    @foreach ($kontak as $item)
                                        @if ($item->tipe == 'Kontak')
                                            <li><a href="https://api.whatsapp.com/send?phone={{ $item->email }}"
                                                    target="_blank" class="text-foot"><i
                                                        class="uil uil-phone me-1"></i> +{{ $item->email }}
                                                    ({{ $item->nama_bagian }})</a></li>
                                        @elseif ($item->tipe == 'Email')
                                            <li><a href="mailto:{{ $item->email }}" class="text-foot"><i
                                                        class="uil uil-envelope me-1"></i> {{ $item->email }}</a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                            <!--end col-->

                            <div class="pt-2 mt-4 col-lg-3 col-md-4 col-12 mt-sm-0 pt-sm-0">
                                <h5 class="footer-head">Alamat</h5>
                                <ul class="mt-4 list-unstyled footer-list">
                                    @foreach ($alamat as $item)
                                        <li>
                                            <a href="{{ $item->maps }}" class="text-foot" target="_blank">
                                                <i class="uil uil-angle-right-b me-1"></i> {{ $item->alamat }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <!--end col-->
                            <!--end col-->
                        </div>
                        <!--end row-->
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!--end container-->

        <div class="footer-py-30 footer-bar">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-sm-12">
                        <div class="text-lg-start text-sm-center">
                            <p class="mb-0">Hak Cipta © {{ now()->year }}</p>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <div class="text-lg-end text-sm-center">
                            <a href="/" class="mb-0 text-white">Giradia</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</div>
