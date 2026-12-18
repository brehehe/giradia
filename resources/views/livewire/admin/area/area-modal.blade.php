<div>
    <div wire:ignore.self class="modal fade" id="foto" tabindex="-1" role="dialog" aria-labelledby="modal-block-normal" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block mb-0 block-rounded block-themed block-transparent">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title">Portfolio Kegiatan</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" wire:click.prevent="close()" data-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="block-content font-size-sm scroll">
                        <img src="{{ asset('storage/'. $foto) }}" class="img-fluid" alt="">
                    </div>
                    <div class="text-right block-content block-content-full border-top">
                        <button class="btn btn-dark" wire:click.prevent="close()" data-dismiss="modal"><i class="mr-1 fa fa-times-circle"></i> Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
