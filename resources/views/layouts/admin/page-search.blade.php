<div class="block-header" style="display: block">
    <div class="row">
        <div class="col-lg-6 col-4">
            <div class="form-inline">
                <label class="ml-3 perpage">Per Page : &nbsp;</label>
                <select wire:model="perPage" class="form-control">
                    <option>10</option>
                    <option>25</option>
                    <option>50</option>
                </select>
            </div>
        </div>
        <div class="col-lg-6 col-8 ml-auto">
            <div class="row">
                <div class="col-8 ml-auto">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fa fa-search mr-1"></i>
                                </span>
                            </div>
                        </div>
                        <input class="form-control" type="text" wire:model="search" placeholder="Search...">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>