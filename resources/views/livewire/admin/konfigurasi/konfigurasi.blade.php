<main id="main-container">
    <div class="bg-body-light border-bottom">
        <div class="content content-full">
            <div class="row">
                <div class="col-lg-10 col-6">
                    <h3 class="my-2">
                        Konfigurasi
                    </h3>
                    <h2 class="h6 font-w500 text-muted mb-0">
                        Giradia
                    </h2>
                </div>
                <div class="col-lg-2 col-6 float-right text-right">
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">
                    Konfigurasi
                </h3>
            </div>
            <div class="block-content block-content-full">
                @if($edit) <form wire:submit.prevent="update()"> @endif
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="d-block">Icon <code>*</code></label>
                                @if(empty($edit))
                                <div class="text-center"><img src="{{ asset('storage/'.$icon) }}" style="width: 50%"></div>
                                @else
                                <div x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true" x-on:livewire-upload-finish="isUploading = false" x-on:livewire-upload-error="isUploading = false" x-on:livewire-upload-progress="progress = $event.detail.progress">
                                    <input wire:model.lazy="icon" class="@error('icon') is-invalid @enderror" type="file">
                                    <div x-show="isUploading">
                                        <progress max="100" x-bind:value="progress"></progress>
                                    </div>
                                </div>
                                @error('icon') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                                @if($icon) <div class="text-center"><img src="{{ $icon->temporaryUrl() }}" class="w-100" style="height: 183px"></div> @endif
                                @endif
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="d-block">Maps <code>*</code></label>
                                @if(empty($edit))
                                <iframe src="{{ $maps }}" style="border-radius: 10px;width: 100%;height: 245px;border: initial;" allowfullscreen="" loading="lazy"></iframe>
                                @else
                                <textarea class="form-control @error('maps') is-invalid @enderror" wire:model.lazy="maps" placeholder="Maps..." style="height: 245px"></textarea>
                                @error('maps') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="row">
                    	<div class="col-6">
                            <div class="form-group">
                                <label>Deskripsi <code>*</code></label>
                                <textarea class="form-control @error('deskripsi') is-invalid @enderror" wire:model.lazy="deskripsi" placeholder="Deskripsi..." @if(empty($edit)) disabled @endif style="height: 206px;"></textarea>
                                @error('deskripsi') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>Alamat <code>*</code></label>
                                <textarea class="form-control @error('alamat') is-invalid @enderror" wire:model.lazy="alamat" placeholder="Alamat..." @if(empty($edit)) disabled @endif></textarea>
                                @error('alamat') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>No. Telepon <code>*</code></label>
                                <input type="text" class="form-control @error('no_telp') is-invalid @enderror" wire:model.lazy="no_telp" placeholder="No. Telepon..." @if(empty($edit)) disabled @endif>
                                @error('no_telp') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>E-Mail <code>*</code></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" wire:model.lazy="email" placeholder="E-Mail..." @if(empty($edit)) disabled @endif>
                                @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="border-top">
                        <button @if($edit) type="submit" @else wire:click="edit()" @endif class="btn btn-warning mt-3 w-100"><i class="fa fa-pencil-alt mr-1"></i> @if($edit) Perbarui @else Edit @endif</button>
                    </div>
                    @if($edit)
                </form> @endif
            </div>
        </div>
    </div>
</main>
