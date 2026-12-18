<?php

namespace App\Http\Livewire\Admin\Area;

use App\Page;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use File;

class Area extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    public $perPage = 10, $type, $no_hp, $search, $gambar, $preview, $pages = 'Client', $email, $foto;

    protected $messages = [
        'gambar.required'           => 'Gambar Harus diupload',
        'gambar.max'                => 'Max Upload Gambar 10mb',
    ];

    public function mount($type)
    {
        if (auth()->user()->role == 'Superuser') {
            if ($type == 'data' || $type == 'tambah') {

                $this->type = $type;
            } elseif (is_numeric($type)) {

                $this->type = $type;

                $data = Page::find($this->type);
                $this->preview = $data['gambar'];
            } else {

                return abort(404);
            }
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->gambar  = '';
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

        if ($this->pages == 'Client') {
            $this->validate([
                'gambar' => 'required|max:10240',
            ]);

            $filepath = $this->gambar->store('upload');
            Page::create([
                'pages'          => $this->pages,
                'gambar' => $filepath,
            ]);
        } elseif ($this->pages == 'Partner') {
            $this->validate([
                'gambar' => 'required|max:10240',
            ]);
            $filepath = $this->gambar->store('upload');

            Page::create([
                'pages'          => $this->pages,
                'gambar'        => $filepath,
            ]);
        }

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Client / Parther Telah Ditambahkan !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        if ($this->pages == 'Client') {
            $this->validate([
                'gambar' => 'max:10240',
            ]);

            $update = Page::find($this->type);

            if ($this->gambar) {
                File::delete(public_path('storage/' . $update->gambar));
                $filepath = $this->gambar->store('upload');
                $update->gambar = $filepath;
            }
            $update->pages = $this->pages;
            $update->save();
        } elseif ($this->pages == 'Partner') {
            $this->validate([
                'gambar' => 'max:10240',
            ]);

            $update = Page::find($this->type);

            if ($this->gambar) {
                File::delete(public_path('storage/' . $update->gambar));
                $filepath = $this->gambar->store('upload');
                $update->gambar = $filepath;
            }
            $update->pages = $this->pages;
            $update->save();
        }


        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Client / Parther Telah Diedit !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function foto($id)
    {
        $this->foto = $id;

        $data = Page::findOrFail($id);
        $this->foto = $data['gambar'];
    }

    public function delete($id)
    {
        if ($id) {
            $data = Page::find($id);
            File::delete(public_path('storage/' . $data->gambar));
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Client / Parther Telah Dihapus !"]);
        }
    }

    public function render()
    {
        return view(
            'livewire.admin.area.area',
            [
                'features' => Page::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
