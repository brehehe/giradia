<?php

namespace App\Http\Livewire\Admin\Konfigurasi;

use App\Configuration;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use File;

class Konfigurasi extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    // Public Sistem
    public $perPage = 10, $search, $type, $edit, $data_id;
    // Public CRUD
    public $icon, $deskripsi, $maps, $alamat, $no_telp, $email;

    public function mount($type)
    {
        if (auth()->user()->role == 'Superuser') {

            if ($type == 'data') {

                $this->type = $type;

                $configuration   = Configuration::find(1);
                $this->icon      = $configuration['icon'];
                $this->deskripsi = $configuration['deskripsi'];
                $this->maps      = $configuration['maps'];
                $this->alamat    = $configuration['alamat'];
                $this->no_telp   = $configuration['no_telp'];
                $this->email     = $configuration['email'];

            } else {

                return abort(404);
            }

        } else {

            return abort(404);
        }
    }

    public function type($get)
    {
        $this->type = $get;
    }

    public function render()
    {
        return view('livewire.admin.konfigurasi.konfigurasi')
        ->extends('layouts.admin.app')
        ->section('content');
    }

    // ---------------------------------------------- || -----------------------------------------------------

    public function edit()
    {
        if (empty($this->edit)) {

            $this->edit = 1;
            $this->icon = '';

        } elseif ($this->edit == 1) {

            $this->edit = null;

        }
    }

    public function update()
    {
        $this->validate([
            'icon'      => 'nullable|image',
            'maps'      => 'required',
            'alamat'    => 'required',
            'no_telp'   => 'required',
            'email'     => 'required',
            'deskripsi' => 'required',
        ]);

        $update = Configuration::find(1);

        if ($this->icon) {
            File::delete(public_path('storage/' . $update->icon));
            $filepath     = $this->icon->store('upload');
            $update->icon = $filepath;
        }

        $update->maps      = $this->maps;
        $update->alamat    = $this->alamat;
        $update->no_telp   = $this->no_telp;
        $update->email     = $this->email;
        $update->deskripsi = $this->deskripsi;
        $update->save();

        session()->flash('message','Konfigurasi Telah Diperbarui.');
        session()->flash('color','warning');

        $this->edit();
    }
    
}
