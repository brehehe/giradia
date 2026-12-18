<?php

namespace App\Http\Livewire\Admin\Portfolio;

use App\Filter;
use App\Portfolio as AppPortfolio;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use File;

class Portfolio extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    public $perPage = 10, $type, $nama_kegiatan, $filter_id, $search, $gambar, $preview, $foto;

    protected $messages = [
        'filter_id.required'        => 'Isi Kolom Kategori !',
        'nama_kegiatan.required'    => 'Isi Kolom Judul !',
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

                $data = AppPortfolio::find($this->type);
                $this->preview = $data['gambar'];
                $this->nama_kegiatan = $data['nama_kegiatan'];
                $this->filter_id = $data['filter_id'];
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

        $data = AppPortfolio::findOrFail($id);
        $this->filter_id = $data['filter_id'];
    }

    public function foto($id)
    {
        $this->foto = $id;

        $data = AppPortfolio::findOrFail($id);
        $this->foto = $data['gambar'];
    }

    public function resetInputFields()
    {
        $this->nama_kegiatan = '';
        $this->filter_id = '';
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
            'nama_kegiatan' => 'required',
            'filter_id' => 'required',
        ]);

        $filepath = $this->gambar->store('upload');

        AppPortfolio::create([
            'nama_kegiatan' => $this->nama_kegiatan,
            'filter_id' => $this->filter_id,
            'gambar' => $filepath,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Portfolio Telah Ditambahkan !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'gambar' => 'max:10240',
            'nama_kegiatan' => 'required',
            'filter_id' => 'required',
        ]);

        $update = AppPortfolio::find($this->type);

        if ($this->gambar) {
            File::delete(public_path('storage/' . $update->gambar));
            $filepath = $this->gambar->store('upload');
            $update->gambar = $filepath;
        }

        $update->nama_kegiatan = $this->nama_kegiatan;
        $update->filter_id = $this->filter_id;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Portfolio Telah Diedit !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = AppPortfolio::find($id);
            File::delete(public_path('storage/' . $data->gambar));
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Portfolio Telah Dihapus !"]);
        }
    }

    public function render()
    {
        return view(
            'livewire.admin.portfolio.portfolio',
            [
                'advantages' => AppPortfolio::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
                'filter' => Filter::get(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
