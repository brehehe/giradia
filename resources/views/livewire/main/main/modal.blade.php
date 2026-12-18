<div>
    <div wire:ignore.self class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">{{ $judul_modal }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="form()">
                    <div class="modal-body scroll">
                        @if ($type == 'wilayah')
                            <div class="row">
                                <div class="col-6">
                                    <div class="mb-3 form-group">
                                        <label class="mb-1 d-block fw-bold">Provinsi <code>*</code></label>
                                        <select class="form-select @error('prov_id') is-invalid @enderror"
                                            wire:model.lazy="prov_id">
                                            <option value="">-- Pilih Provinsi --</option>
                                            @foreach ($provinces as $result)
                                                <option value="{{ $result->prov_id }}">{{ $result->prov_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('prov_id') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3 form-group">
                                        <label class="mb-1 d-block fw-bold">Kota <code>*</code></label>
                                        <select class="form-select @error('city_id') is-invalid @enderror"
                                            wire:model.lazy="city_id">
                                            <option value="">-- Pilih Kota --</option>
                                            @foreach ($cities as $result)
                                                <option value="{{ $result->city_id }}">{{ $result->city_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('city_id') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3 form-group">
                                        <label class="mb-1 d-block fw-bold">Kecamatan <code>*</code></label>
                                        <select class="form-select @error('dis_id') is-invalid @enderror"
                                            wire:model.lazy="dis_id">
                                            <option value="">-- Pilih Kecamatan --</option>
                                            @foreach ($districts as $result)
                                                <option value="{{ $result->dis_id }}">{{ $result->dis_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('dis_id') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3 form-group">
                                        <label class="mb-1 d-block fw-bold">Kelurahan / Desa <code>*</code></label>
                                        <select class="form-select @error('subdis_id') is-invalid @enderror"
                                            wire:model.lazy="subdis_id">
                                            <option value="">-- Pilih Kelurahan / Desa --</option>
                                            @foreach ($subdistricts as $result)
                                                <option value="{{ $result->subdis_id }}">
                                                    {{ $result->subdis_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('subdis_id') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-2 form-group">
                                        <label class="mb-1 d-block fw-bold">Alamat Lengkap <code>*</code></label>
                                        <textarea wire:model.lazy="alamat_lengkap"
                                            class="form-control @error('alamat_lengkap') is-invalid @enderror"
                                            placeholder="Alamat Lengkap..."></textarea>
                                        @error('alamat_lengkap') <span
                                            class="invalid-feedback">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        @elseif($type == 'data')
                            <div class="row">
                                <div class="col-6">
                                    <div class="mb-3 form-group">
                                        <label class="mb-1 d-block fw-bold">Nama Lengkap <code>*</code></label>
                                        <input type="text"
                                            class="form-control @error('nama_lengkap') is-invalid @enderror"
                                            wire:model.lazy="nama_lengkap" autofocus placeholder="Nama Lengkap...">
                                        @error('nama_lengkap') <span
                                            class="invalid-feedback">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3 form-group">
                                        <label class="mb-1 d-block fw-bold">Nama Panggilan <code>*</code></label>
                                        <input type="text"
                                            class="form-control @error('nama_panggilan') is-invalid @enderror"
                                            wire:model.lazy="nama_panggilan" placeholder="Nama Panggilan...">
                                        @error('nama_panggilan') <span
                                            class="invalid-feedback">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3 form-group">
                                        <label class="mb-1 d-block fw-bold">NIK <code>*</code></label>
                                        <input type="number" class="form-control @error('ktp') is-invalid @enderror"
                                            wire:model.lazy="ktp" placeholder="NIK...">
                                        @error('ktp') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3 form-group">
                                        <label class="mb-1 d-block fw-bold">No. Telepon <code>*</code></label>
                                        <input type="number" class="form-control @error('no_telp') is-invalid @enderror"
                                            wire:model.lazy="no_telp" placeholder="Nomer Telepon...">
                                        @error('no_telp') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3 form-group">
                                        <label class="mb-1 d-block fw-bold">E-Mail <code>*</code></label>
                                        <input type="text" class="form-control @error('email') is-invalid @enderror"
                                            wire:model.lazy="email" placeholder="Email...">
                                        @error('email') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @elseif($type == 'detail')
                            <div class="p-sm-4">
                                <div class="row">
                                    <div class="col-6 font-size-sm">
                                        <p class="h3">Wilayah</p>
                                        <address>
                                            {{ $alamat_lengkap }}<br>
                                            {{ $kelurahan }}, {{ $kecamatan }}<br>
                                            {{ $kota }}, {{ $provinsi }}<br>
                                            Indonesia
                                        </address>
                                    </div>
                                    <div class="text-right col-6 font-size-sm">
                                        <p class="h3">Data Pelanggan</p>
                                        <address>
                                            {{ $nama_lengkap }} ({{ $nama_panggilan }})<br>
                                            {{ $ktp }}<br>
                                            {{ $no_telp }}<br>
                                            {{ $email }}
                                        </address>
                                    </div>
                                </div>
                                <div class="table-responsive push">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Paket WiFi</th>
                                                <th>Keterangan</th>
                                                <th class="text-right">Harga</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <p class="mb-1 font-w600">{{ $paketdipilih->nama_paket }}</p>
                                                </td>
                                                <td>
                                                    @foreach ($detailpaket->where('package_id', $paketdipilih->id) as $result)
                                                        {{ $result->keterangan }} <br>
                                                    @endforeach
                                                </td>
                                                <td class="text-right">@currency($paketdipilih->harga)</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" class="text-right font-w600">Total</td>
                                                <td class="text-right">@currency($paketdipilih->harga)</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <p class="py-3 my-3 text-center font-size-sm text-muted border-top">
                                    Anda Akan Dihubungi Admin Kami Melalui Whatsapp Dengan No. Telp Yang Anda Masukkan
                                </p>
                            </div>
                        @elseif($type == 'selesai')
                            <center class="mt-2">
                                <button class="btn btn-success" style="width: 200px;height: 200px;border-radius: 50%">
                                    <i class="bi bi-check" style="font-size: 60px"></i>
                                </button>
                                <p class="mt-2 fw-bold">Terimakasih Telah Menjadi Pelanggan Kami !</p>
                            </center>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            @if ($type == 'selesai')
                                <a href="javascript:void(0)" class="btn btn-outline-dark" data-bs-dismiss="modal"><i
                                        class="mr-1 bi bi-x-circle"></i> Tutup</a>
                            @else
                                @if ($type == 'data' || $type == 'detail')
                                    <a href="javascript:void(0)" class="btn btn-warning" wire:click="back"><i
                                            class="mr-1 bi bi-arrow-left"></i> Kembali</a>
                                @endif
                                @if ($type == 'detail')
                                    <button type="submit" class="btn btn-success">Kirim <i
                                            class="ml-1 bi bi-check2-circle"></i></button>
                                @else
                                    <button type="submit" class="btn btn-success">Selanjutnya <i
                                            class="ml-1 bi bi-arrow-right"></i></button>
                                @endif
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="view" tabindex="-1" aria-labelledby="modalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Detail Paket @foreach ($pakets as $item) <b>{{ $item->nama_paket }}</b> @endforeach</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body scroll">
                    <h5>Fitur</h5>
                    <ul class="mb-3 list-unstyled ps-0">
                        @foreach ($detailpaket->where('package_id', $view)->whereNotNull('fitur')
                            as $result)
                            <li class="mb-0 fs-normal">
                                <span class="text-primary h5 me-2"><i
                                        class="align-middle uil uil-check-circle"></i></span>
                                {{ $result->fitur }}
                            </li>
                        @endforeach
                    </ul>
                    <h5>Addons</h5>
                    <ul class="mb-0 list-unstyled ps-0">
                        @foreach ($detailpaket->where('package_id', $view)->whereNotNull('addons')
                            as $result)
                            <li class="mb-0 fs-normal">
                                <span class="text-primary h5 me-2"><i
                                        class="align-middle uil uil-check-circle"></i></span>
                                {{ $result->fitur }}
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <a href="javascript:void(0)" class="btn btn-outline-dark" data-bs-dismiss="modal"><i
                                class="mr-1 bi bi-x-circle"></i> Tutup</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
