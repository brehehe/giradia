<main id="main-container">
    @if($registered == '1') <script>setTimeout(function () { window.location.href='/admin'; }, 1500);</script> @endif
    <div class="bg-image" style="background-image: url('https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?ixlib=rb-1.2.1&ixid=MXwxMjA3fDB8MHxleHBsb3JlLWZlZWR8MXx8fGVufDB8fHw%3D&w=1000&q=80');background-repeat: no-repeat;background-size: contain;">
        <!-- Photo By unsplash.com -->
        <div class="row no-gutters" style="background-color: rgb(59 70 84 / 36%)!important;">
            <div class="hero-static col-lg-4 d-none d-lg-flex flex-column justify-content-center" wire:ignore>
                <div class="p-4 p-xl-5 flex-grow-1 d-flex align-items-center"></div>
                <div class="p-4 p-xl-5">
                    <p class="font-w500 font-size-h3 text-white mb-3">
                        Kasespim
                    </p>
                    <p class="font-w500 text-white-50 font-size-sm mb-0">
                        Admin Panel &copy; <span data-toggle="year-copy"></span>
                    </p>
                </div>
            </div>
            <div class="hero-static col-lg-8 d-flex flex-column align-items-center bg-white">
                <div class="p-4 w-100 flex-grow-1 d-flex align-items-center">
                    <div class="w-100">
                        <div class="text-center mb-5">
                            <h1 class="font-w700 mb-2">
                                Register
                            </h1>
                            <h2 class="font-size-base text-muted">
                                Silahkan Daftar Terlebih Dahulu
                            </h2>
                        </div>
                        <div class="row no-gutters justify-content-center">
                            <div class="col-sm-8 col-xl-4">
                                <form class="js-validation-signup" wire:submit.prevent="register">
                                    <div class="form-group">
                                        <input type="text" class="form-control form-control-lg form-control-alt py-4 @error('name') is-invalid @enderror" wire:model.lazy="name" placeholder="Nama / Username" autocomplete="off">
                                        @error('name') <span class="invalid-feedback d-block" role="alert">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control form-control-lg form-control-alt py-4 @error('email') is-invalid @enderror" wire:model.lazy="email" placeholder="E-Mail" autocomplete="off">
                                        @error('email') <span class="invalid-feedback d-block" role="alert">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input id="password" type="password" class="form-control form-control-alt form-control-lg py-4 @error('password') is-invalid @enderror" wire:model.lazy="password" autocomplete="off" placeholder="Password">
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-alt-dark" onclick="showPassword()"><i id="changeicon" class="fa fa-eye-slash"></i></button>
                                            </div>
                                        </div>
                                        @error('password') <span class="invalid-feedback d-block" role="alert">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-lg btn-outline-success w-100" @if($registered == 1) disabled @endif>
                                            <i class="fa fa-fw fa-plus mr-1 opacity-50"></i> Daftar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-4 py-3 w-100 d-lg-none d-flex flex-column flex-sm-row justify-content-between font-size-sm text-center text-sm-left" wire:ignore>
                    <p class="font-w500 text-black-50 py-2 mb-0">
                        <strong>Admin Panel</strong> &copy; <span data-toggle="year-copy"></span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>
