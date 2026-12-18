<main id="main-container">
    @include('livewire.admin.paket.paket-modal')
    <div class="bg-body-light border-bottom">
        <div class="content content-full">
            <div class="row">
                <div class="col-lg-10 col-6">
                    <h3 class="my-2">
                        Paket
                    </h3>
                    <h2 class="h6 font-w500 text-muted mb-0">
                        Giradia
                    </h2>
                </div>
                <div class="col-lg-2 col-6 float-right text-right">
                    @if ($type == 'data')
                    <a href="/admin/paket/tambah" class="btn btn-rounded btn-outline-success"><i class="fa fa-fw fa-plus mr-1"></i> Tambah</a>
                    @elseif($type == 'tambah' || is_numeric($type))
                    <button type="button" class="btn btn-rounded btn-outline-dark" wire:click="type('data')"><i class="fa fa-fw fa-chevron-left mr-1"></i> Kembali</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default @if ($type=='data' ) mb-4 @endif">
                <h3 class="block-title">
                    @if ($type == 'data') Table Paket @elseif($type == 'tambah')
                    Tambah Paket @elseif(is_numeric($type)) Edit Paket @endif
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
                                <th>Nama Paket</th>
                                <th>Harga</th>
                                <th class="text-center">Detail</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($package ?? '' as $data)
                            <tr>
                                <td class="text-center font-size-sm">
                                    <strong>{{ $package->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                </td>
                                <td class="font-size-sm">
                                    {{ $data->category->name }}
                                </td>
                                <td class="font-size-sm">
                                    {{ $data->nama_paket }}
                                </td>
                                <td class="font-size-sm">
                                    @currency($data->harga)
                                </td>
                                <td class="text-center font-size-sm">
                                    <button wire:click="view({{ $data->id }})" data-toggle="modal" data-target="#modal" class="btn btn-info btn-sm"><i class="fa fa-fw fa-info"></i></button>
                                </td>
                                <td class="text-center font-size-sm">
                                    <a href="/admin/paket/{{ $data->id }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fa fa-fw fa-pencil-alt"></i>
                                    </a>
                                    <button onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete({{ $data->id }})" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Hapus"><i class="fa fa-fw fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col">
                        {{ $package->links() }}
                    </div>
                    <div class="col text-right text-muted mt-2 mb-4">
                        Showing {{ $package->firstItem() }} to {{ $package->lastItem() }} out of
                        {{ $package->total() }} results
                    </div>
                </div>
                @elseif($type == 'tambah' || is_numeric($type))
                @if(!$edit) <form wire:submit.prevent="@if ($type=='tambah' ) store() @elseif(is_numeric($type)) update() @endif" class="font-size-sm"> @endif
                    <div class="form-group">
                        <label class="d-block">Produk Kategori <code>*</code></label>
                        @foreach ($category as $item)
                            <label class="label-custom">
                                <input type="radio" name="tipe" wire:model.lazy="tipe" value="{{ $item->id }}">
                                <span>{{ $item->name }}</span>
                            </label>
                            @endforeach
                            @error('tipe') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="d-block">Detail<code>*</code></label>
                        @foreach ($subcategory as $item)
                            <label class="label-custom">
                                <input type="radio" name="subtipe" wire:model.lazy="subtipe" value="{{ $item->id }}">
                                <span>{{ $item->name }}</span>
                            </label>
                        @endforeach
                        @error('subtipe') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Nama Paket <code>*</code></label>
                                <input type="text" class="form-control @error('nama_paket') is-invalid @enderror" wire:model.defer="nama_paket" autofocus placeholder="Nama Paket...">
                                @error('nama_paket') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Harga <code>*</code></label>
                                <input type="text" class="form-control @error('harga') is-invalid @enderror" wire:model.defer="harga" type-currency="IDR" autofocus placeholder="Harga...">
                                @error('harga') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @if($type == 'tambah')
                    <label class="d-block">Fitur <code>*</code></label>
                    <div class="form-group">
                        <input type="text" class="form-control @error('fitur.0') is-invalid @enderror" wire:model.defer="fitur.0" autofocus placeholder="fitur...">
                        @error('fitur.0') <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    @foreach ($inputs_fitur as $key => $value)
                    <div class="input-group mb-3">
                        <input type="text" class="form-control @error('fitur.*') is-invalid @enderror" wire:model.defer="fitur.{{ $value }}" autofocus placeholder="Fitur...">
                        <div class="input-group-append">
                            <button class="btn btn-danger" wire:click.prevent="remove_fitur({{ $key }})"><i class="fa fa-trash-alt"></i></button>
                        </div>
                        @error('fitur.*') <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    @endforeach
                    <div class="form-group">
                        <button class="btn text-white btn-info btn-sm" wire:click.prevent="add_fitur({{ $i }})"><i class="fa fa-plus mr-1"></i> Fitur</button>
                    </div>
                    <label class="d-block">Add-ons <code>*</code></label>
                    <div class="form-group">
                        <input type="text" class="form-control @error('addons.0') is-invalid @enderror" wire:model.defer="addons.0" autofocus placeholder="Add-ons...">
                        @error('addons.0') <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    @foreach ($inputs_addons as $key => $value)
                    <div class="input-group mb-3">
                        <input type="text" class="form-control @error('addons.*') is-invalid @enderror" wire:model.defer="addons.{{ $value }}" autofocus placeholder="Add-ons...">
                        <div class="input-group-append">
                            <button class="btn btn-danger" wire:click.prevent="remove_addons({{ $key }})"><i class="fa fa-trash-alt"></i></button>
                        </div>
                        @error('addons.*') <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    @endforeach
                    <div class="form-group">
                        <button class="btn text-white btn-info btn-sm" wire:click.prevent="add_addons({{ $i }})"><i class="fa fa-plus mr-1"></i> Add-ons</button>
                    </div>
                    @elseif(is_numeric($type))
                    <label class="d-block">Fitur <code>*</code></label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control @error('fitur') is-invalid @enderror" wire:model="fitur" autofocus placeholder="Fitur...">
                        <div class="input-group-append">
                            <a href="javascript:void(0)" class="btn btn-success" wire:click="store_fitur()"><i class="fa fa-plus"></i></a>
                        </div>
                        @error('fitur') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    @foreach($details->whereNotNull('fitur') as $result)
                    @if($edit == $result->id)<form wire:submit.prevent="update_fitur">@endif
                        <div class="input-group mb-3">
                            <input type="text" class="form-control @error('fitur_edit') is-invalid @enderror" @if($edit==$result->id) wire:model="fitur_edit" @else value="{{ $result->fitur }}" disabled @endif autofocus placeholder="Fitur...">
                            <div class="input-group-append">
                                @if($edit == $result->id)
                                <button type="submit" class="btn btn-warning"><i class="fa fa-check"></i></button>
                                @else
                                <a href="javascript:void(0)" class="btn btn-warning" wire:click="edit_fitur({{ $result->id }})"><i class="fa fa-pencil-alt"></i></a>
                                <a href="javascript:void(0)" wire:click="delete_fitur({{ $result->id }})" class="btn btn-danger"><i class="fa fa-trash"></i></a>
                                @endif
                            </div>
                            @error('fitur') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        @if($edit == $result->id)</form>@endif
                    @endforeach
                    <label class="d-block">Add-ons <code>*</code></label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control @error('addons') is-invalid @enderror" wire:model="addons" autofocus placeholder="Add-ons...">
                        <div class="input-group-append">
                            <a href="javascript:void(0)" class="btn btn-success" wire:click="store_addons()"><i class="fa fa-plus"></i></a>
                        </div>
                        @error('addons') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    @foreach($details->whereNotNull('addons') as $result)
                    @if($edit == $result->id)<form wire:submit.prevent="update_addons">@endif
                        <div class="input-group mb-3">
                            <input type="text" class="form-control @error('addons_edit') is-invalid @enderror" @if($edit==$result->id) wire:model="addons_edit" @else value="{{ $result->addons }}" disabled @endif autofocus placeholder="Addons...">
                            <div class="input-group-append">
                                @if($edit == $result->id)
                                <button type="submit" class="btn btn-warning"><i class="fa fa-check"></i></button>
                                @else
                                <a href="javascript:void(0)" class="btn btn-warning" wire:click="edit_addons({{ $result->id }})"><i class="fa fa-pencil-alt"></i></a>
                                <a href="javascript:void(0)" wire:click="delete_addons({{ $result->id }})" class="btn btn-danger"><i class="fa fa-trash"></i></a>
                                @endif
                            </div>
                            @error('addons') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        @if($edit == $result->id)</form>@endif
                    @endforeach
                    @endif
                    <hr>
                    <div class="mb-4">
                        <button id="submit" type="submit" class="btn @if ($type=='tambah' ) btn-success @elseif(is_numeric($type)) btn-warning @endif w-100" @if(is_numeric($type) && $edit || is_numeric($type) && $fitur || is_numeric($type) && $addons) disabled @endif><i class="fa @if ($type=='tambah') fa-plus @elseif(is_numeric($type)) fa-pencil-alt @endif mr-1"></i>
                            @if ($type == 'tambah') Tambah
                            @elseif(is_numeric($type)) Perbarui
                            @endif
                        </button>
                    </div>
                    @if(!$edit)
                </form> @endif
                @endif
            </div>
        </div>
    </div>
</main>
