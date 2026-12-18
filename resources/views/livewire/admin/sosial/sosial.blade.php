<main id="main-container">
    <div class="bg-body-light border-bottom">
        <div class="content content-full">
            <div class="row">
                <div class="col-lg-10 col-6">
                    <h3 class="my-2">
                        Sosial Media
                    </h3>
                    <h2 class="h6 font-w500 text-muted mb-0">
                        Giradia
                    </h2>
                </div>
                <div class="col-lg-2 col-6 float-right text-right">
                    @if ($type == 'data')
                        <a href="/admin/sosial/tambah" class="btn btn-rounded btn-outline-success"><i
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
                @if ($type == 'data') Table Sosial Media @elseif($type == 'tambah')
                    Tambah Sosial Media @elseif(is_numeric($type)) Edit Sosial Media @endif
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
                                    <th>Link</th>
                                    <th>Sosial Media</th>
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
                                            <a href="{{ $data->link }}" target="_Blank">link</a>
                                        </td>
                                        <td>
                                            {{ $data->sosial_media }}
                                        </td>
                                        <td class="text-center font-size-sm">
                                            <a href="/admin/sosial/{{ $data->id }}" class="btn btn-sm btn-warning"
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
                            <label>Link <code>*</code></label>
                            <input type="text" class="form-control @error('link') is-invalid @enderror"
                                wire:model.defer="link" autofocus placeholder="Link...">
                            @error('link') <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <hr>
                        <div class="form-group">
                            <label>Sosial Media <code>(Facebook, Instagram) *</code></label>
                            <input type="text" class="form-control @error('sosial_media') is-invalid @enderror"
                                wire:model.defer="sosial_media" autofocus placeholder="Sosial Media...">
                            @error('sosial_media') <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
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
