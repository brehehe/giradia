<main id="main-container">
    @include('livewire.admin.kontak.kontak-modal')
    <div class="bg-body-light border-bottom">
        <div class="content content-full">
            <div class="row">
                <div class="col-lg-10 col-6">
                    <h3 class="my-2">
                        Kontak
                    </h3>
                    <h2 class="h6 font-w500 text-muted mb-0">
                        Giradia
                    </h2>
                </div>
                <div class="col-lg-2 col-6 float-right text-right">
                    @if ($type == 'data')
                        <a href="/admin/kontak/tambah" class="btn btn-rounded btn-outline-success"><i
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
            <div class="block-header block-header-default @if ($type == 'data') mb-4 @endif">
                <h3 class="block-title">
                @if ($type == 'data') Table Kontak @elseif($type == 'tambah')
                    Tambah Kontak @elseif(is_numeric($type)) Edit Kontak @endif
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
                                    <th>Tipe</th>
                                    <th>Kontak</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($features ?? '' as $data)
                                    <tr>
                                        <td class="text-center font-size-sm">
                                            <strong>{{ $features->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                        </td>
                                        <td>
                                            {{ $data->tipe }}
                                        </td>
                                        <td>
                                            {{ $data->email }} @if($data->tipe == 'Kontak'){{ '('.$data->nama_bagian.')' }}@endif
                                        </td>
                                        <td class="text-center font-size-sm">
                                            <a href="/admin/kontak/{{ $data->id }}" class="btn btn-sm btn-warning"
                                                title="Edit">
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
                            {{ $features->links() }}
                        </div>
                        <div class="col text-right text-muted mt-2 mb-4">
                            Showing {{ $features->firstItem() }} to {{ $features->lastItem() }} out of
                            {{ $features->total() }} results
                        </div>
                    </div>
                @elseif($type == 'tambah' || is_numeric($type))
                    <form wire:submit.prevent="@if ($type == 'tambah') store() @elseif(is_numeric($type)) update() @endif" class="font-size-sm">
                        <div class="form-group">
                            <label class="d-block">Tipe <code>*</code></label>
                            <label class="label-custom">
                                <input type="radio" name="tipe" wire:model.lazy="tipe" value="Email">
                                <span>Email</span>
                            </label>
                            <label class="label-custom">
                                <input type="radio" name="tipe" wire:model.lazy="tipe" value="Kontak">
                                <span>Kontak</span>
                            </label>
                            @error('tipe') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        @if ($tipe == 'Email')
                            <div class="form-group">
                                <label>Email <code>*</code></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    wire:model.defer="email" autofocus placeholder="Email...">
                                @error('email') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        @elseif ($tipe == 'Kontak')
                            <div class="form-group">
                                <label>Nama Bagian <code>*</code></label>
                                <input type="text" class="form-control @error('nama_bagian') is-invalid @enderror"
                                    wire:model.defer="nama_bagian" autofocus placeholder="Nama Bagian...">
                                @error('nama_bagian') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <hr>
                            <div class="form-group">
                                <label>No Handphone <code>*</code></label>
                                <input type="number" class="form-control @error('no_hp') is-invalid @enderror"
                                    wire:model.defer="no_hp" autofocus placeholder="No Handphone...">
                                @error('no_hp') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        @endif
                        <hr>
                        <div class="mb-4">
                            <button id="submit" type="submit"
                                class="btn @if ($type == 'tambah') btn-success @elseif(is_numeric($type)) btn-warning @endif
                                w-100"><i
                                    class="fa @if ($type == 'tambah') fa-plus @elseif(is_numeric($type)) fa-pencil-alt @endif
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
