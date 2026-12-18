<?php

namespace App\Http\Livewire\Admin\Kelebihan;

use App\Advantages;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use File;

class Kelebihan extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    public $perPage = 10, $type, $title, $body, $search, $gambar, $preview, $foto;

    protected $messages = [
        'body.required' => 'Isi Kolom Body !',
        'title.required' => 'Isi Kolom Judul !',
        'gambar.required' => 'Gambar Harus diupload',
        'gambar.max' => 'Max Upload Gambar 10mb',
    ];

    public function mount($type)
    {
        if (auth()->user()->role == 'Superuser') {
            if ($type == 'data' || $type == 'tambah') {

                $this->type = $type;
            } elseif (is_numeric($type)) {

                $this->type = $type;

                $data = Advantages::find($this->type);
                $this->preview = $data['gambar'];
                $this->title = $data['title'];
                $this->body = $data['body'];
            } else {

                return abort(404);
            }
        } else {

            return abort(404);
        }
    }

    public function view($id)
    {
        $this->view = $id;

        $data = Advantages::findOrFail($id);
        $this->body = $data['body'];
    }

    public function foto($id)
    {
        $this->foto = $id;

        $data = Advantages::findOrFail($id);
        $this->foto = $data['gambar'];
    }

    public function resetInputFields()
    {
        $this->title = '';
        $this->body = '';
        $this->gambar = '';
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
            'gambar' => 'required|max:10240',
            'title' => 'required',
            'body' => 'required',
        ]);

        $filepath = $this->gambar->store('upload');

        Advantages::create([
            'title' => $this->title,
            'body' => $this->body,
            'gambar' => $filepath,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Kelebihan Telah Ditambahkan !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'gambar' => 'max:10240',
            'title' => 'required',
            'body' => 'required',
        ]);

        $update = Advantages::find($this->type);

        if ($this->gambar) {
            File::delete(public_path('storage/' . $update->gambar));
            $filepath = $this->gambar->store('upload');
            $update->gambar = $filepath;
        }

        $update->title = $this->title;
        $update->body = $this->body;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Kelebihan Telah Diedit !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Advantages::find($id);
            File::delete(public_path('storage/' . $data->gambar));
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Kelebihan Telah Dihapus !"]);
        }
    }

    public function render()
    {
        return view(
            'livewire.admin.kelebihan.kelebihan',
            [
                'advantages' => Advantages::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
