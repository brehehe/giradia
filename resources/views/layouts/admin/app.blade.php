<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="initial-scale=1.0, shrink-to-fit=no">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel</title>
    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <!-- Icons -->
    <link rel="shortcut icon" href="{{ asset('assets/logo.png') }}">
    <!-- Styles -->
    <link rel="stylesheet" id="css-main" href="{{ asset('assets/admin/css/oneui.min.css') }}">
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <link rel="stylesheet" href="{{ asset('assets/admin/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}">
    <link rel="stylesheet" href="{{ asset('') }}assets/admin/js/plugins/flatpickr/flatpickr.min.css">
    <link rel="stylesheet" href="{{ asset('') }}assets/admin/js/plugins/select2/css/select2.min.css">
    <style type="text/css">
    .block-content.scroll {
        max-height: calc(100vh - 180px);
        overflow-y: auto;
    }

    ::placeholder {
        color: grey !important;
        opacity: 0.6 !important;
    }

    img {
        object-fit: contain !important;
    }

    .perpage {
        font-size: .730rem;
        font-weight: 600;
        line-height: 1.75rem;
        text-transform: uppercase;
        letter-spacing: .0625rem;
    }

    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }

    .label-custom {
        background-color: #d9e2f6;
        border-radius: 99em;
        transition: 0.25s ease;
        cursor: pointer;
        font-weight: 500;
        position: relative;
        overflow: hidden;
        height: 40px;
    }

    .label-custom input {
        display: none;
    }

    .label-custom input:checked+span:before {
        box-shadow: inset 0 0 0 0.4375em #00005c;
    }

    .label-custom span {
        margin-top: 4px;
        justify-content: center;
        display: flex;
        align-items: center;
        padding: 0.375em 0.75em 0.375em 0.375em;
        border-radius: 99em;
        transition: 0.25s ease;
        font-size: 14px;
    }

    .label-custom span:before {
        font-size: 11px;
        display: flex;
        flex-shrink: 0;
        content: "";
        background-color: #fff;
        width: 1.5em;
        height: 1.5em;
        border-radius: 50%;
        margin-right: 0.375em;
        transition: 0.25s ease;
        box-shadow: inset 0 0 0 0.125em #00005c;
    }

    </style>
    @yield('style')
    @livewireStyles
</head>

<body>
    @guest
    @else
    <div id="page-container" class="sidebar-o enable-page-overlay sidebar-dark side-scroll page-header-fixed main-content-narrow side-trans-enabled">
        <nav id="sidebar" aria-label="Main Navigation">
            <div class="content-header bg-white-5">
                <a class="font-w600 text-dual" href="/">
                    <span class="smini-visible font-size-h5">
                        A<span class="font-w400">P</span>
                    </span>
                    <span class="smini-hide font-size-h5 tracking-wider">
                        Admin<span class="font-w400">Panel</span>
                    </span>
                </a>
                <div>
                    <a class="d-lg-none btn btn-sm btn-dual ml-1" data-toggle="layout" data-action="sidebar_close" href="javascript:void(0)">
                        <i class="fa fa-fw fa-times"></i>
                    </a>
                </div>
            </div>
            <div class="js-sidebar-scroll">
                <div class="content-side">
                    <livewire:admin.navigation>
                </div>
            </div>
        </nav>
        <header id="page-header">
            <div class="content-header">
                <div class="d-flex align-items-center">
                    <button type="button" class="btn btn-sm btn-dual mr-2 d-lg-none" data-toggle="layout" data-action="sidebar_toggle">
                        <i class="fa fa-fw fa-bars"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-dual mr-2 d-none d-lg-inline-block" data-toggle="layout" data-action="sidebar_mini_toggle">
                        <i class="fa fa-fw fa-bars"></i>
                    </button>
                </div>
                <div class="d-flex align-items-center">
                    <div class="dropdown d-inline-block ml-2">
                        <button type="button" class="btn btn-sm btn-dual d-flex align-items-center" id="page-header-user-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="d-sm-inline-block ml-1">{{ Auth::user()->name }}</span>
                            <i class="fa fa-fw fa-angle-down d-sm-inline-block ml-1 mt-1"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-right p-0 border-0" aria-labelledby="page-header-user-dropdown">
                            <livewire:auth.logout>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        @endguest
        @yield('content')
        @guest
        @else
        <footer id="page-footer" class="bg-body-light">
            <div class="content py-3">
                <div class="row font-size-sm">
                    <div class="col-sm-6 order-sm-2 py-1 text-center text-sm-right">
                        <b>Giradia</b>
                    </div>
                    <div class="col-sm-6 order-sm-1 py-1 text-center text-sm-left">
                        Hak Cipta &copy; <span data-toggle="year-copy"></span>
                    </div>
                </div>
            </div>
        </footer>
        @endguest
    </div>
    <!-- Template By OneUI -->
    @livewireScripts
    <!-- JS Core -->
    <script src="{{ asset('assets/admin/js/oneui.core.min.js') }}"></script>
    <!-- JS -->
    <script src="{{ asset('assets/admin/js/oneui.app.min.js') }}"></script>
    <!-- Page JS Plugins -->
    <script src="{{ asset('assets/admin/js/plugins/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('assets') }}/admin/js/plugins/flatpickr/flatpickr.min.js"></script>
    <script src="{{ asset('assets/admin/js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <!-- Page JS Code -->
    <script src="{{ asset('assets/admin/js/pages/be_ui_animations.min.js') }}"></script>
    <script src="{{ asset('') }}assets/admin/js/plugins/select2/js/select2.full.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <!-- Page JS Helpers (jQuery Sparkline Plugins) -->
    <script src="https://cdn.ckeditor.com/ckeditor5/27.1.0/classic/ckeditor.js"></script>
    <script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .then(editor => {
            document.querySelector('#submit').addEventListener('click', () => {
                let note = $('#editor').data('note');
                eval(note).set('detail', editor.getData());
            });
        })
        .catch(error => {});

    jQuery(function() {
        One.helpers(['sparkline', 'flatpickr', 'table-tools-sections', 'datepicker', 'select2', '']);
    });

    function showPassword() {
        var x = document.getElementById("password");
        var i = document.getElementById("changeicon");

        if (x.type === "password") {
            i.setAttribute("class", "fa fa-eye");
            x.type = "text";
        } else {
            i.setAttribute("class", "fa fa-eye-slash");
            x.type = "password";
        }
    }

    window.livewire.on("Popup", () => {
        $('#modal').modal('hide');
    });

    const Toast = Swal.mixin({
        toast: true,
        position: 'bottom-right',
        showConfirmButton: false,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    window.addEventListener('alert', ({ detail: { type, message, timer } }) => {
        Toast.fire({
            icon: type,
            title: message,
            timer: timer
        })
    });

    document.addEventListener('livewire:load', function() {
        document.querySelectorAll('input[type-currency="IDR"]').forEach((element) => {
            element.addEventListener('keyup', function(e) {
                let cursorPostion = this.selectionStart;
                let value = parseInt(this.value.replace(/[^,\d]/g, ''));
                let originalLenght = this.value.length;
                if (isNaN(value)) {
                    this.value = "";
                } else {
                    this.value = value.toLocaleString('id-ID', {
                        currency: 'IDR',
                        style: 'currency',
                        minimumFractionDigits: 0
                    });
                    cursorPostion = this.value.length - originalLenght + cursorPostion;
                    this.setSelectionRange(cursorPostion, cursorPostion);
                }
            });
        });
    });

    </script>
    @yield('javascript')
</body>

</html>
