<main id="main-container">
    @include('livewire.admin.customer.customer-modal')
    <div class="bg-body-light border-bottom">
        <div class="content content-full">
            <div class="row">
                <div class="col-lg-10 col-6">
                    <h3 class="my-2">
                        Customer
                    </h3>
                    <h2 class="h6 font-w500 text-muted mb-0">
                        Research Center
                    </h2>
                </div>
                <div class="col-lg-2 col-6 float-right text-right">
                    @if ($type == 'data')
                        <a wire:click="type('tambah')" class="btn btn-rounded btn-outline-success"><i
                                class="fa fa-fw fa-plus mr-1"></i> Tambah</a>
                    @elseif($type == 'tambah' || is_numeric($type))
                        <button type="button" class="btn btn-rounded btn-outline-dark" wire:click="type('data')"><i
                                class="fa fa-fw fa-chevron-left mr-1"></i> Kembali</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default @if ($type=='data' ) mb-4 @endif">
                <h3 class="block-title">
                @if ($type == 'data') Table Customer @elseif($type == 'tambah')
                    Tambah Customer @elseif(is_numeric($type)) Edit Customer @endif
                </h3>
            </div>
            @if ($type == 'data') @include('layouts.admin.page-search') @endif
            <div class="block-content">
                @if ($type == 'data')
                    <div class="table-responsive">
                        <table class="table table-borderless table-striped table-vcenter">
                            <thead>
                                <tr>
                                    <th class="text-center">NO</th>
                                    <th>No. Pelanggan</th>
                                    <th>Nama Lengkap</th>
                                    <th>Nama Panggilan</th>
                                    <th>KTP</th>
                                    <th>No. Telepon</th>
                                    <th>Email</th>
                                    <th>Nama Paket</th>
                                    <th>Provinsi</th>
                                    <th>Kota</th>
                                    <th>Kecamatan</th>
                                    <th>Kelurahan</th>
                                    <th>Tgl Terdaftar</th>
                                    <th>Terakhir Diperbarui</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($customer ?? '' as $data)
                                    <tr>
                                        <td class="text-center font-size-sm">
                                            <strong>{{ $customer->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                        </td>
                                        <td>{{ $data->no_pelanggan }}</td>
                                        <td>{{ $data->nama_lengkap }}</td>
                                        <td>{{ $data->nama_panggilan }}</td>
                                        <td>{{ $data->ktp }}</td>
                                        <td>{{ $data->no_telp }}</td>
                                        <td>{{ $data->email }}</td>
                                        <td>@if($data->package) {{ $data->package->nama_paket }} @else - @endif</td>
                                        <td>{{ $data->provinsi }}</td>
                                        <td>{{ $data->kota }}</td>
                                        <td>{{ $data->kecamatan }}</td>
                                        <td>{{ $data->kelurahan }}</td>
                                        <td class="font-size-sm">
                                            {{ $data->created_at->isoFormat('dddd, D MMMM Y') }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $data->updated_at->isoFormat('dddd, D MMMM Y') }}
                                        </td>
                                        <td class="text-center font-size-sm">
                                            <a href="/admin/customer/{{ $data->id }}"
                                                class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fa fa-fw fa-pencil-alt"></i>
                                            </a>
                                            <button
                                                onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                wire:click="delete({{ $data->id }})" class="btn btn-sm btn-danger"
                                                data-toggle="tooltip" title="Hapus">
                                                <i class="fa fa-fw fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col">
                            {{ $customer->links() }}
                        </div>
                        <div class="col text-right text-muted mt-2 mb-4">
                            Showing {{ $customer->firstItem() }} to {{ $customer->lastItem() }} out of
                            {{ $customer->total() }} results
                        </div>
                    </div>
                @elseif($type == 'tambah' || is_numeric($type))
                    <form wire:submit.prevent="@if ($type=='tambah' ) store() @elseif(is_numeric($type)) update() @endif" class="font-size-sm">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Nama Lengkap <code>*</code></label>
                                    <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror"
                                        wire:model.defer="nama_lengkap" autofocus placeholder="Nama Lengkap...">
                                    @error('nama_lengkap') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Nama Panggilan <code>*</code></label>
                                    <input type="text"
                                        class="form-control @error('nama_panggilan') is-invalid @enderror"
                                        wire:model.defer="nama_panggilan" placeholder="Nama Panggilan...">
                                    @error('nama_panggilan') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>KTP <code>*</code></label>
                                    <input type="number" class="form-control @error('ktp') is-invalid @enderror"
                                        wire:model.defer="ktp" placeholder="KTP...">
                                    @error('ktp') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Nomer Telepon <code>*</code></label>
                                    <input type="number" class="form-control @error('no_telp') is-invalid @enderror"
                                        wire:model.defer="no_telp" placeholder="Nomer Telepon...">
                                    @error('no_telp') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Email <code>*</code></label>
                                    <input type="text" class="form-control @error('email') is-invalid @enderror"
                                        wire:model.defer="email" placeholder="Email...">
                                    @error('email') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Paket <code>*</code></label>
                                    <select class="form-control @error('package_id') is-invalid @enderror" wire:model.defer="package_id" style="width: 100%;" data-placeholder="Choose one..">
                                        <option value=""></option>
                                        @foreach ($package as $result)
                                            <option value="{{ $result->id }}">{{ $result->nama_paket }}</option>
                                        @endforeach
                                    </select>
                                    @error('package_id') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Provinsi <code>*</code></label>
                                    <input type="text" class="form-control @error('provinsi') is-invalid @enderror"
                                        wire:model.defer="provinsi" placeholder="Provinsi...">
                                    @error('provinsi') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Kota <code>*</code></label>
                                    <input type="text" class="form-control @error('kota') is-invalid @enderror"
                                        wire:model.defer="kota" placeholder="Kota...">
                                    @error('kota') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Kecamatan <code>*</code></label>
                                    <input type="text" class="form-control @error('kecamatan') is-invalid @enderror"
                                        wire:model.defer="kecamatan" placeholder="Kecamatan...">
                                    @error('kecamatan') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Kelurahan <code>*</code></label>
                                    <input type="text" class="form-control @error('kelurahan') is-invalid @enderror"
                                        wire:model.defer="kelurahan" placeholder="Kelurahan...">
                                    @error('kelurahan') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Alamat Lengkap <code>*</code></label>
                            <textarea wire:model.defer="alamat_lengkap" class="form-control @error('alamat_lengkap') is-invalid @enderror"
                                value="Alamat...">{{ $alamat_lengkap }}</textarea>
                            @error('alamat_lengkap') <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <hr>
                        <div class="mb-4">
                            <button id="submit" type="submit" class="btn @if ($type=='tambah' ) btn-success @elseif(is_numeric($type)) btn-warning @endif
                                w-100"><i class="fa @if ($type=='tambah' ) fa-plus @elseif(is_numeric($type)) fa-pencil-alt @endif
                                    mr-1"></i>
                                @if ($type == 'tambah') Tambah
                                @elseif(is_numeric($type)) Perbarui @endif
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</main>
