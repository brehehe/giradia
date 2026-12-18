<main id="main-container">
    @include('livewire.admin.warung.warung-modal')
    <div class="bg-body-light border-bottom">
        <div class="content content-full">
            <div class="row">
                <div class="col-lg-8 col-6">
                    <h3 class="my-2">
                        Detail Kategori Produk ({{ $name_kategori }})
                    </h3>
                    <h2 class="h6 font-w500 text-muted mb-0">
                        Giradia
                    </h2>
                </div>
                <div class="col-lg-4 col-6 float-right text-right">
                    @if($type == 'data')
                    <a wire:click="type('tambah','tambah')" class="btn btn-rounded btn-outline-success"><i class="fa fa-fw fa-plus mr-1"></i> Tambah</a>
                    <a href="/admin/produk/data" class="btn btn-rounded btn-outline-dark"><i class="fa fa-fw fa-chevron-left mr-1"></i> Kembali</a>
                    @elseif($type == 'tambah' || is_numeric($type))
                    <button type="button" class="btn btn-rounded btn-outline-dark" wire:click="type('data','kembali')"><i class="fa fa-fw fa-chevron-left mr-1"></i> Kembali</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Table Detail Kategori</h3>
            </div>
            <div class="block-content">
                @if($type == 'data')
                @include('layouts.admin.page-search')
                <div class="table-responsive">
                    <table class="table table-borderless table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th class="text-center">NO</th>
                                <th class="text-center">Produk Detail Kategori</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($coffees as $data)
                            <tr>
                                <td class="text-center font-size-sm">
                                    <strong>{{ (($coffees->currentPage() * $perPage) - $perPage) + $loop->iteration }}</strong>
                                </td>
                                <td class="font-size-sm text-center">
                                    {{ $data->name }}
                                </td>
                                <td class="text-center font-size-sm">
                                    <a class="btn btn-sm btn-warning" title="Edit" wire:click="type({{ $data->id }},'edit')">
                                        <i class="fa fa-fw fa-pencil-alt"></i>
                                    </a>
                                    <button onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete({{ $data->id }})" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Hapus">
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
                        {{ $coffees->links() }}
                    </div>
                    <div class="col text-right text-muted mt-2 mb-4">
                        Showing {{ $coffees->firstItem() }} to {{ $coffees->lastItem() }} out of {{ $coffees->total() }} results
                    </div>
                </div>
                @elseif($type == 'tambah' || is_numeric($type))
                <form wire:submit.prevent="@if ($type=='tambah' ) store() @elseif(is_numeric($type)) update() @endif" class="font-size-sm">
                    <div class="form-group">
                        <label>Produk Kategori <code>*</code></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.lazy="name" autofocus placeholder="Produk Kategori...">
                        @error('name') <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Judul <code>*</code></label>
                        <input type="text" class="form-control @error('text') is-invalid @enderror" wire:model.lazy="text" placeholder="Judul...">
                        @error('text') <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Deskripsi <code>*</code></label>
                        <textarea wire:model.lazy="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Deskripsi..."></textarea>
                        @error('deskripsi') <span class="invalid-feedback">{{ $message }}</span>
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
