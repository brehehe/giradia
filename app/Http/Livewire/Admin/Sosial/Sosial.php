<?php

namespace App\Http\Livewire\Admin\Sosial;

use App\Social;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Sosial extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    public $perPage = 10, $type, $link, $search, $preview, $foto, $sosial_media;

    protected $messages = [
        'link.required' => 'Isi Kolom Judul !',
        'sosial_media.required' => 'Isi Kolom Sosial Media !',
    ];

    public function mount($type)
    {
        if (auth()->user()->role == 'Superuser') {
            if ($type == 'data' || $type == 'tambah') {

                $this->type = $type;
            } elseif (is_numeric($type)) {

                $this->type = $type;

                $data = Social::find($this->type);
                $this->link = $data['link'];
                $this->sosial_media = $data['sosial_media'];
            } else {

                return abort(404);
            }
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->link = '';
        $this->sosial_media = '';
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
            'link' => 'required',
            'sosial_media' => 'required',
        ]);

        Social::create([
            'link' => $this->link,
            'sosial_media' => $this->sosial_media,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Sosial Media Telah Ditambahkan !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'link' => 'required',
            'sosial_media' => 'required',
        ]);

        $update = Social::find($this->type);

        $update->link = $this->link;
        $update->sosial_media = $this->sosial_media;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Sosial Media Telah Diedit !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Social::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Sosial Media Telah Dihapus !"]);
        }
    }

    public function render()
    {
        return view(
            'livewire.admin.sosial.sosial',
            [
                'features' => Social::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
