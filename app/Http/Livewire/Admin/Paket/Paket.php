<?php

namespace App\Http\Livewire\Admin\Paket;

use App\Category;
use App\Detail;
use App\Package;
use App\SubCategory;
use File;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Paket extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    public $perPage = 10, $type, $nama_paket, $detail, $harga, $search, $gambar, $fitur, $inputs_fitur = [], $inputs_addons = [], $i = 1, $j = 1, $preview, $edit, $fitur_edit, $tipe, $data_id, $view, $addons, $addons_edit;

    public $subtipe;

    public function add_fitur($i)
    {
        $i = $i + 1;
        $this->i = $i;
        array_push($this->inputs_fitur, $i);
    }

    public function add_addons($j)
    {
        $j = $j + 1;
        $this->j = $j;
        array_push($this->inputs_addons, $j);
    }

    public function remove_fitur($i)
    {
        unset($this->inputs_fitur[$i]);
    }

    public function remove_addons($j)
    {
        unset($this->inputs_addons[$j]);
    }

    protected $messages = [
        'tipe.required' => 'Pilih Produk Kategori !',
        'subtipe.required' => 'Pilih Detail !',
        'nama_paket.required' => 'Isi Kolom Nama Paket !',
        'harga.required' => 'Isi Kolom Harga !',
        'fitur.0.required' => 'Isi Kolom Fitur !',
        'fitur.*.required' => 'Isi Kolom Fitur !',
        'addons.0.required' => 'Isi Kolom Add-ons !',
        'addons.*.required' => 'Isi Kolom Add-ons !',
    ];

    public function view($id)
    {
        $this->view = $id;

        $data = Package::findOrFail($id);
        $this->preview = $data['gambar'];
        $this->nama_paket = $data['nama_paket'];
        $this->harga = $data['harga'];
        $category = Category::find($data['category_id']);
        $sub_category = SubCategory::find($data['sub_category_id']);

        $this->tipe = $category['name'];
        $this->subtipe = $sub_category['name'];
    }

    public function mount($type)
    {
        if (auth()->user()->role == 'Superuser') {

            if ($type == 'data' || $type == 'tambah') {

                $this->type = $type;
            } elseif (is_numeric($type)) {

                $this->type = $type;

                $data = Package::find($this->type);
                $this->preview = $data['gambar'];
                $this->nama_paket = $data['nama_paket'];
                $this->harga = $data['harga'];
                $this->tipe = $data['category_id'];
                $this->subtipe = $data['sub_category_id'];
            } else {

                return abort(404);
            }
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->reset(['nama_paket', 'harga', 'gambar', 'fitur', 'tipe', 'subtipe', 'addons']);
    }

    public function close()
    {
        $this->resetInputFields();
    }

    public function type($get)
    {
        $this->type = $get;
    }

    public function store()
    {
        $this->validate([
            'nama_paket' => 'required',
            'harga' => 'required',
            'tipe' => 'required',
            'subtipe' => 'required',
            'subtipe' => 'required',
            'fitur.0' => 'nullable',
            'fitur.*' => 'nullable',
            'addons.0' => 'nullable',
            'addons.*' => 'nullable',
            'tipe' => 'required',
        ]);


        $package = Package::create([
            'nama_paket' => $this->nama_paket,
            'category_id' => $this->tipe,
            'sub_category_id' => $this->subtipe,
            'harga' => str_replace(['Rp', ' ', '.'], '', $this->harga),
        ]);

        if ($this->fitur) {

            $fitur = $this->fitur;

            foreach ($fitur as $key => $value) {
                Detail::create([
                    'package_id' => $package->id,
                    'fitur' => $fitur[$key],
                ]);
            }
        }

        if ($this->addons) {

            $addons = $this->addons;

            foreach ($addons as $key => $value) {
                Detail::create([
                    'package_id' => $package->id,
                    'addons' => $addons[$key],
                ]);
            }
        }

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Paket Telah Ditambahkan !",
        ]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'nama_paket' => 'required',
            'harga' => 'required',
            'tipe' => 'required',
            'subtipe' => 'required',
        ]);

        $update = Package::find($this->type);

        if ($this->gambar) {
            File::delete(public_path('storage/' . $update->gambar));
            $filepath = $this->gambar->store('upload');
            $update->gambar = $filepath;
        }

        $update->nama_paket = $this->nama_paket;
        $update->category_id = $this->tipe;
        $update->sub_category_id = $this->subtipe;
        $update->harga = str_replace(['Rp', ' ', '.'], '', $this->harga);
        $update->save();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Paket Telah Diedit !",
        ]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Package::find($id);
            File::delete(public_path('storage/' . $data->gambar));
            $data->delete();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Paket Telah Dihapus !",
            ]);
        }
    }

    public function store_fitur()
    {
        $this->validate([
            'fitur' => 'required',
        ]);

        $package = Detail::create([
            'package_id' => $this->type,
            'fitur' => $this->fitur,
        ]);

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Fitur Telah Ditambah !",
        ]);

        $this->reset(['fitur']);
    }

    public function store_addons()
    {
        $this->validate([
            'addons' => 'required',
        ]);

        $package = Detail::create([
            'package_id' => $this->type,
            'addons' => $this->addons,
        ]);

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Fitur Telah Ditambah !",
        ]);

        $this->reset(['fitur']);
    }

    public function edit_fitur($id)
    {
        $this->edit = $id;

        $data = Detail::find($id);
        $this->data_id = $data['id'];
        $this->fitur_edit = $data['fitur'];
    }

    public function edit_addons($id)
    {
        $this->edit = $id;

        $data = Detail::find($id);
        $this->data_id = $data['id'];
        $this->addons_edit = $data['addons'];
    }

    public function update_fitur()
    {
        $this->validate([
            'fitur_edit' => 'required',
        ]);

        Detail::find($this->data_id)->update([
            'fitur' => $this->fitur_edit,
        ]);

        $this->edit = null;
        $this->reset(['fitur_edit']);

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Fitur Telah Diedit !",
        ]);
    }

    public function update_addons()
    {
        $this->validate([
            'addons_edit' => 'required',
        ]);

        Detail::find($this->data_id)->update([
            'addons' => $this->addons_edit,
        ]);

        $this->edit = null;
        $this->reset(['addons_edit']);

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Add-ons Telah Diedit !",
        ]);
    }

    public function delete_fitur($id)
    {
        if ($id) {
            $data = Detail::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Fitur Telah Dihapus !",
            ]);
        }
    }

    public function delete_addons($id)
    {
        if ($id) {
            $data = Detail::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Add-ons Telah Dihapus !",
            ]);
        }
    }

    public function render()
    {
        return view(
            'livewire.admin.paket.paket',
            [
                'package' => Package::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
                'details' => Detail::where('package_id', $this->type)->get(),
                'category' => Category::get(),
                'subcategory' => SubCategory::where('category_id', $this->tipe)->get(),
                'detail_package' => Detail::where('package_id', $this->view)->get(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
