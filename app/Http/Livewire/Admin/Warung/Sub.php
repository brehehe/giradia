<?php

namespace App\Http\Livewire\Admin\Warung;

use App\Category;
use App\SubCategory;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Sub extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    // Public System
    public $perPage = 10, $type, $search, $modal, $modal_icon, $modal_class, $warung_id, $form, $data_id;
    // Public SubCategory
    public $name, $category_id, $text, $deskripsi, $slug, $name_kategori;

    protected $messages = [
        'name.required' => 'Harap isi Detail Produk Kategori !',
        'text.required' => 'Harap isi Judul !',
        'deskripsi.required' => 'Harap isi Deskripsi !',
    ];

    public function mount($type, $id)
    {
        if (auth()->user()->role == 'Superuser') {

            if ($type == 'data' || $type == 'tambah') {

                $this->type = $type;
                $this->slug = $id;
                $data = Category::where('slug', $this->slug)->first();
                $this->name_kategori = $data['name'];
                $this->category_id = $data['id'];
            } elseif (is_numeric($type)) {

                $this->type = $type;
                $this->category_id = $id;

                $data = SubCategory::where('category_id', $this->category_id)->find($this->type);
                $this->data_id = $data['id'];
                $this->category_id = $data['category_id'];
                $this->name = $data['name'];
                $this->text = $data['text'];
                $this->deskripsi = $data['deskripsi'];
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
            'livewire.admin.warung.sub',
            [
                'coffees' => SubCategory::search($this->search)
                    ->orderBy('id', 'desc')
                    ->where('category_id', $this->category_id)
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

            $data = SubCategory::findOrFail($get);
            $this->data_id = $data['id'];
            $this->category_id = $data['category_id'];
            $this->name = $data['name'];

            if ($message == 'edit') {

                $this->type = $get;
            }
        }
    }

    public function resetInputFields()
    {
        $this->reset(['name', 'data_id', 'text', 'deskripsi']);
    }

    public function close()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $this->validate([
            'name' => 'required',
        ]);

        SubCategory::create([
            'category_id' => $this->category_id,
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'text' => $this->text,
            'deskripsi' => $this->deskripsi,
        ]);

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Detail Produk Kategori Telah Ditambahkan !",
        ]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'name' => 'required',
        ]);

        $update = SubCategory::find($this->data_id);

        $update->category_id = $this->category_id;
        $update->name = $this->name;
        $update->slug = Str::slug($this->name);
        $update->text = $this->text;
        $update->deskripsi = $this->deskripsi;
        $update->save();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Detail Produk Kategori Telah Diedit !",
        ]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = SubCategory::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Detail Produk Kategori Telah Dihapus !",
            ]);
        }
    }
}
