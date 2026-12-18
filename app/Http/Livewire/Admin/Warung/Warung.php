<?php

namespace App\Http\Livewire\Admin\Warung;

use App\Category as CRUD;
use App\Province;
use App\City;
use App\District;
use App\Subdistrict;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use File;


class Warung extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    // Public System
    public $perPage = 10, $type, $search, $modal, $modal_icon, $modal_class, $warung_id, $form, $data_id;
    // Public CRUD
    public $name;

    protected $messages = [
        'name.required'      => 'Harap isi Produk Kategori !',
    ];

    public function mount($type)
    {
        if (auth()->user()->role == 'Superuser') {

            if ($type == 'data' || $type == 'tambah') {

                $this->type = $type;
            } elseif (is_numeric($type)) {

                $this->type = $type;

                $data            = CRUD::find($this->type);
                $this->data_id   = $data['id'];
                $this->name      = $data['name'];
            } else {

                return abort(404);
            }
        } else {

            return abort(404);
        }
    }

    public function render()
    {
        return view(
            'livewire.admin.warung.warung',
            [
                'coffees'      => CRUD::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }

    public function type($get, $message)
    {
        if ($message == 'tambah' || $message == 'kembali') {

            $this->type = $get;
        } elseif ($message == 'edit' || $message == 'detail') {

            $data            = CRUD::findOrFail($get);
            $this->data_id   = $data['id'];
            $this->name      = $data['name'];

            if ($message == 'edit') {

                $this->type = $get;
            }
        }
    }

    public function resetInputFields()
    {
        $this->reset(['name','data_id']);
    }

    public function close()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $this->validate([
            'name'      => 'required',
        ]);

        CRUD::create([
            'name'      => $this->name,
            'slug'      => Str::slug($this->name),
        ]);

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Produk Kategori Telah Ditambahkan !"
        ]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'name'      => 'required'
        ]);

        $update            = CRUD::find($this->data_id);

        $update->name      = $this->name;
        $update->slug      = Str::slug($this->name);
        $update->save();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Produk Kategori Telah Diedit !"
        ]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = CRUD::find($id);
            File::delete(public_path('storage/' . $data->foto));
            $data->delete();

            $this->dispatchBrowserEvent('alert', [
                'timer'   => 3000,
                'type'    => 'success',
                'message' => "Produk Kategori Telah Dihapus !"
            ]);
        }
    }
}
