<?php

namespace App\Http\Livewire\Admin\Alamat;

use App\Live;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Alamat extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    public $perPage = 10, $type, $alamat, $maps, $search, $preview, $foto;

    protected $messages = [
        'alamat.required' => 'Isi Kolom Alamat !',
        'maps.required' => 'Isi Kolom Maps !',
    ];

    public function mount($type)
    {
        if (auth()->user()->role == 'Superuser') {
            if ($type == 'data' || $type == 'tambah') {

                $this->type = $type;
            } elseif (is_numeric($type)) {

                $this->type = $type;

                $data = Live::find($this->type);
                $this->alamat = $data['alamat'];
                $this->maps = $data['maps'];
            } else {

                return abort(404);
            }
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->alamat = '';
        $this->maps = '';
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
            'alamat' => 'required',
            'maps' => 'required',
        ]);

        Live::create([
            'alamat' => $this->alamat,
            'maps' => $this->maps,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Alamat Telah Ditambahkan !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'alamat' => 'required',
        ]);

        $update = Live::find($this->type);

        $update->alamat = $this->alamat;
        $update->maps = $this->maps;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Alamat Telah Diedit !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Live::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Alamat Telah Dihapus !"]);
        }
    }

    public function render()
    {
        return view(
            'livewire.admin.alamat.alamat',
            [
                'features' => Live::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
