<main id="main-container">
    @include('livewire.admin.area.area-modal')
    <div class="bg-body-light border-bottom">
        <div class="content content-full">
            <div class="row">
                <div class="col-lg-10 col-6">
                    <h3 class="my-2">
                        Area
                    </h3>
                    <h2 class="mb-0 h6 font-w500 text-muted">
                        Giradia
                    </h2>
                </div>
                <div class="float-right text-right col-lg-2 col-6">
                    @if ($type == 'data')
                        <a href="/admin/area/tambah" class="btn btn-rounded btn-outline-success"><i
                                class="mr-1 fa fa-fw fa-plus"></i> Tambah</a>
                    @elseif($type == 'tambah' || is_numeric($type))
                        <button type="button" class="btn btn-rounded btn-outline-dark" wire:click="type('data')"><i
                                class="mr-1 fa fa-fw fa-chevron-left"></i> Kembali</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default @if ($type == 'data') mb-4 @endif">
                <h3 class="block-title">
                @if ($type == 'data') Table Area @elseif($type == 'tambah')
                    Tambah Area @elseif(is_numeric($type)) Edit Area @endif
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
                                    <th>Foto</th>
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
                                            {{ $data->pages }}
                                        </td>
                                        <td>
                                            <a href="javascript::void(0)" wire:click="foto({{ $data->id }})"
                                                data-toggle="modal" data-target="#foto">Lihat Gambar</a>
                                        </td>
                                        <td class="text-center font-size-sm">
                                            <a href="/admin/area/{{ $data->id }}" class="btn btn-sm btn-warning"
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
                        <div class="mt-2 mb-4 text-right col text-muted">
                            Showing {{ $features->firstItem() }} to {{ $features->lastItem() }} out of
                            {{ $features->total() }} results
                        </div>
                    </div>
                @elseif($type == 'tambah' || is_numeric($type))
                    <form wire:submit.prevent="@if ($type == 'tambah') store() @elseif(is_numeric($type)) update() @endif" class="font-size-sm">
                        <div class="form-group">
                            <label class="d-block">Tipe <code>*</code></label>
                            <label class="label-custom">
                                <input type="radio" name="pages" wire:model.lazy="pages" value="Client">
                                <span>Client</span>
                            </label>
                            <label class="label-custom">
                                <input type="radio" name="pages" wire:model.lazy="pages" value="Partner">
                                <span>Partner</span>
                            </label>
                            @error('pages') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        @if ($pages == 'Client')
                            <div class="form-group">
                                <label>Gambar <code>*</code></label>
                                <div x-data="{ isUploading: false, progress: 0 }"
                                    x-on:livewire-upload-start="isUploading = true"
                                    x-on:livewire-upload-finish="isUploading = false"
                                    x-on:livewire-upload-error="isUploading = false"
                                    x-on:livewire-upload-progress="progress = $event.detail.progress">
                                    <input wire:model.lazy="gambar" class="@error('gambar') is-invalid @enderror"
                                        type="file">
                                    <div x-show="isUploading">
                                        <progress max="100" x-bind:value="progress"></progress>
                                    </div>
                                </div>
                                @error('gambar') <span class="invalid-feedback d-block">*{{ $message }}</span>
                                @enderror
                                @if ($gambar)
                                    Gambar Review :
                                    <img src="{{ $gambar->temporaryUrl() }}" class="w-100">
                                @else
                                    @if (is_numeric($type))
                                        <img src="{{ asset('storage/' . $preview) }}" class="w-100"
                                            style="height: 183px">
                                    @endif
                                @endif
                            </div>
                        @elseif ($pages == 'Partner')
                            <div class="form-group">
                                <label>Gambar <code>*</code></label>
                                <div x-data="{ isUploading: false, progress: 0 }"
                                    x-on:livewire-upload-start="isUploading = true"
                                    x-on:livewire-upload-finish="isUploading = false"
                                    x-on:livewire-upload-error="isUploading = false"
                                    x-on:livewire-upload-progress="progress = $event.detail.progress">
                                    <input wire:model.lazy="gambar" class="@error('gambar') is-invalid @enderror"
                                        type="file">
                                    <div x-show="isUploading">
                                        <progress max="100" x-bind:value="progress"></progress>
                                    </div>
                                </div>
                                @error('gambar') <span class="invalid-feedback d-block">*{{ $message }}</span>
                                @enderror
                                @if ($gambar)
                                    Gambar Review :
                                    <img src="{{ $gambar->temporaryUrl() }}" class="w-100">
                                @else
                                    @if (is_numeric($type))
                                        <img src="{{ asset('storage/' . $preview) }}" class="w-100"
                                            style="height: 183px">
                                    @endif
                                @endif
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
