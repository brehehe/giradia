<div>
    <ul class="nav-main">
        <li class="nav-main-heading" style="margin-top: -20px;font-size: 10px">Dashboard</li>
        <li class="mt-2 nav-main-item">
            <a class="nav-main-link {{ Request::is('admin') ? 'active' : '' }}" href="/admin">
                <i class="ml-1 nav-main-link-icon fa fa-home"></i>
                <span class="ml-1 nav-main-link-name">Halaman Utama</span>
            </a>
        </li>
        <li class="nav-main-heading" style="font-size: 10px;">Menu</li>
        @if (Auth::user()->role == 'Superuser')
            <li class="mt-2 nav-main-item">
                <a class="nav-main-link {{ Request::is('admin/paket/*') ? 'active' : '' }}" href="/admin/paket/data">
                    <i class="ml-1 nav-main-link-icon fa fa-smile"></i>
                    <span class="ml-1 nav-main-link-name">Paket</span>
                </a>
            </li>
            <li class="mt-2 nav-main-item">
                <a class="nav-main-link {{ Request::is('admin/produk/*','admin/subproduk/*/*') ? 'active' : '' }}" href="/admin/produk/data">
                    <i class="ml-1 nav-main-link-icon fa fa-list-alt"></i>
                    <span class="ml-1 nav-main-link-name">Produk Kategori</span>
                </a>
            </li>
            <li class="mt-2 nav-main-item">
                <a class="nav-main-link {{ Request::is('admin/customer/*') ? 'active' : '' }}"
                    href="/admin/customer/data">
                    <i class="ml-1 nav-main-link-icon fa fa-info"></i>
                    <span class="ml-1 nav-main-link-name">Customer</span>
                </a>
            </li>
            <li class="mt-2 nav-main-item">
                <a class="nav-main-link {{ Request::is('admin/area/*') ? 'active' : '' }}"
                    href="/admin/area/data">
                    <i class="ml-1 nav-main-link-icon fa fa-users"></i>
                    <span class="ml-1 nav-main-link-name">Page</span>
                </a>
            </li>
            <li class="mt-2 nav-main-item">
                <a class="nav-main-link {{ Request::is('admin/kelebihan/*') ? 'active' : '' }}"
                    href="/admin/kelebihan/data">
                    <i class="ml-1 nav-main-link-icon fa fa-images"></i>
                    <span class="ml-1 nav-main-link-name">Kelebihan</span>
                </a>
            </li>
            <li class="mt-2 nav-main-item">
                <a class="nav-main-link {{ Request::is('admin/fitur/*') ? 'active' : '' }}"
                    href="/admin/fitur/data">
                    <i class="ml-1 nav-main-link-icon fa fa-hospital"></i>
                    <span class="ml-1 nav-main-link-name">Fitur</span>
                </a>
            </li>
            <li class="mt-2 nav-main-item">
                <a class="nav-main-link {{ Request::is('admin/kategori/*') ? 'active' : '' }}"
                    href="/admin/kategori/data">
                    <i class="ml-1 nav-main-link-icon fa fa-list"></i>
                    <span class="ml-1 nav-main-link-name">Kategori</span>
                </a>
            </li>
            <li class="mt-2 nav-main-item">
                <a class="nav-main-link {{ Request::is('admin/portfolio/*') ? 'active' : '' }}"
                    href="/admin/portfolio/data">
                    <i class="ml-1 nav-main-link-icon fa fa-image"></i>
                    <span class="ml-1 nav-main-link-name">Portfolio</span>
                </a>
            </li>
            <li class="mt-2 nav-main-item">
                <a class="nav-main-link {{ Request::is('admin/alamat/*') ? 'active' : '' }}"
                    href="/admin/alamat/data">
                    <i class="ml-1 nav-main-link-icon fa fa-home"></i>
                    <span class="ml-1 nav-main-link-name">Alamat</span>
                </a>
            </li>
            <li class="mt-2 nav-main-item">
                <a class="nav-main-link {{ Request::is('admin/kontak/*') ? 'active' : '' }}"
                    href="/admin/kontak/data">
                    <i class="ml-1 nav-main-link-icon fa fa-phone-alt"></i>
                    <span class="ml-1 nav-main-link-name">Kontak</span>
                </a>
            </li>
            <li class="mt-2 nav-main-item">
                <a class="nav-main-link {{ Request::is('admin/sosial/*') ? 'active' : '' }}"
                    href="/admin/sosial/data">
                    <i class="ml-1 nav-main-link-icon fa fa-laptop"></i>
                    <span class="ml-1 nav-main-link-name">Sosial Media</span>
                </a>
            </li>
            <li class="mt-2 nav-main-item">
                <a class="nav-main-link {{ Request::is('admin/konfigurasi/*') ? 'active' : '' }}"
                    href="/admin/konfigurasi/data">
                    <i class="ml-1 nav-main-link-icon fa fa-receipt"></i>
                    <span class="ml-1 nav-main-link-name">Konfigurasi</span>
                </a>
            </li>
        @else
        @endif
    </ul>
</div>
