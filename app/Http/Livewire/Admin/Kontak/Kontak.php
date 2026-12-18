<?php

namespace App\Http\Livewire\Admin\Kontak;

use App\Contact;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Kontak extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    public $perPage = 10, $type, $nama_bagian, $no_hp, $search, $preview, $foto, $tipe = 'Email', $email;

    protected $messages = [
        'nama_bagian.required'  => 'Isi Kolom Nama Bagian !',
        'no_hp.required'        => 'Isi Kolom Nomor Handphone !',
        'email.required'          => 'Harap isi E-Mail !',
        'email.email'             => 'Beri tanda @ | Contoh : admin@gmail.com',
    ];

    public function mount($type)
    {
        if (auth()->user()->role == 'Superuser') {
            if ($type == 'data' || $type == 'tambah') {

                $this->type = $type;
            } elseif (is_numeric($type)) {

                $this->type = $type;

                $data = Contact::find($this->type);
                $this->tipe = $data['tipe'];
                $this->nama_bagian = $data['nama_bagian'];
                $this->email = $data['email'];
                $this->no_hp = $data['email'];
            } else {

                return abort(404);
            }
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->nama_bagian  = '';
        $this->email        = '';
        $this->no_hp        = '';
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
        if ($this->tipe == 'Email') {
            $this->validate([
                'email'         => 'required|email',
            ]);

            Contact::create([
                'tipe'          => $this->tipe,
                'email'         => $this->email,
            ]);
        } elseif ($this->tipe == 'Kontak') {
            $this->validate([
                'nama_bagian'   => 'required',
                'no_hp'         => 'required',
            ]);

            Contact::create([
                'tipe'          => $this->tipe,
                'nama_bagian'   => $this->nama_bagian,
                'email'         => $this->no_hp,
            ]);
        }

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Kontak Telah Ditambahkan !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        if ($this->tipe == 'Email') {
            $this->validate([
                'email'         => 'required|email',
            ]);

            $update = Contact::find($this->type);

            $update->tipe        = $this->tipe;
            $update->email       = $this->email;
            $update->save();

        } elseif ($this->tipe == 'Kontak') {
            $this->validate([
                'nama_bagian'   => 'required',
                'no_hp'         => 'required',
            ]);

            $update = Contact::find($this->type);

            $update->tipe        = $this->tipe;
            $update->nama_bagian = $this->nama_bagian;
            $update->email       = $this->no_hp;
            $update->save();
        }


        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Kontak Telah Diedit !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Contact::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Kontak Telah Dihapus !"]);
        }
    }

    public function render()
    {
        return view(
            'livewire.admin.kontak.kontak',
            [
                'features' => Contact::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
