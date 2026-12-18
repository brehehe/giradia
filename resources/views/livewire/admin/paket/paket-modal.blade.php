<div>
    <div wire:ignore.self class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modal-block-normal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block block-rounded block-themed block-transparent mb-0">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title">Detail</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" wire:click.prevent="close()" data-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="block-content font-size-sm scroll">
                    	@if($view)
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Produk Kategori <code>*</code></label>
                                    <input type="text" class="form-control" wire:model.lazy="tipe" autofocus placeholder="Produk Kategori..." disabled>
                                    @error('tipe') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Detail <code>*</code></label>
                                    <input type="text" class="form-control" wire:model.lazy="subtipe" autofocus placeholder="Detail..." disabled>
                                    @error('subtipe') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Nama Paket <code>*</code></label>
                                    <input type="text" class="form-control" wire:model.lazy="nama_paket" autofocus placeholder="Nama Paket..." disabled>
                                    @error('nama_paket') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Harga <code>*</code></label>
                                    <input type="text" class="form-control" value="@currency($harga)" type-currency="IDR" autofocus placeholder="Harga..." disabled>
                                    @error('harga') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Fitur <code>*</code></label>
                            @foreach($detail_package->whereNotNull('fitur') as $result)
                            <input type="text" class="form-control mb-1" value="{{ $result->fitur }}" disabled autofocus placeholder="Fitur...">
                            @endforeach
                        </div>
                        <div class="form-group">
                            <label>Add-ons <code>*</code></label>
                            @foreach($detail_package->whereNotNull('addons') as $result)
                            <input type="text" class="form-control mb-1" value="{{ $result->addons }}" disabled autofocus placeholder="Add-ons...">
                            @endforeach
                        </div>
                        @endif
                    </div>
                    <div class="block-content block-content-full text-right border-top">
                        <button class="btn btn-dark" wire:click.prevent="close()" data-dismiss="modal"><i class="fa fa-times-circle mr-1"></i> Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
