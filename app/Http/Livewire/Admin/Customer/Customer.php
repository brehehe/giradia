<?php

namespace App\Http\Livewire\Admin\Customer;

use App\Customer as AppCustomer;
use App\Package;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use File;

class Customer extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    public $perPage = 10, $type, $search, $no_pelanggan, $ktp, $nama_lengkap, $nama_panggilan, $kelurahan, $kecamatan, $kota, $provinsi, $no_telp, $email, $package_id, $alamat_lengkap;

    protected $messages = [
        'ktp.required'            => 'Harap isi NIK KTP !',
        'ktp.string'              => 'Harap isi Menggunkan Angka !',
        'ktp.min'                 => 'Harap isi NIK KTP Min 16 !',
        'ktp.max'                 => 'Harap isi NIK KTP Max 16 !',
        'nama_lengkap.required'   => 'Harap isi Nama Lengkap !',
        'nama_panggilan.required' => 'Harap isi Nama Panggilan !',
        'kelurahan.required'      => 'Harap isi Kelurahan !',
        'kecamatan.required'      => 'Harap isi Kecamatan !',
        'kota.required'           => 'Harap isi Kota !',
        'provinsi.required'       => 'Harap isi Provinsi !',
        'no_telp.required'        => 'Harap isi No Telepon !',
        'no_telp.string'          => 'Harap isi Menggunkan Angka !',
        'no_telp.min'             => 'Harap isi No Telepon no_telp Min 9 !',
        'no_telp.max'             => 'Harap isi No Telepon no_telp Max 14 !',
        'email.required'          => 'Harap isi E-Mail !',
        'email.email'             => 'Beri tanda @ | Contoh : admin@gmail.com',
        'email.unique'            => 'E-Mail ini telah digunakan.',
        'package_id.required'     => 'Harap isi Nama Paket !',
        'alamat_lengkap.required' => 'Harap isi Alamat Lengkap !',
    ];

    public function view($id)
    {
        $this->view = $id;

        $data = AppCustomer::findOrFail($id);
        $this->detail = $data['detail'];
    }

    public function mount($type)
    {
        if (auth()->user()->role == 'Superuser') {

            if ($type == 'data' || $type == 'tambah') {

                $this->type = $type;
                
            } elseif (is_numeric($type)) {

                $this->type = $type;

                $data = AppCustomer::find($this->type);
                $this->ktp = $data['ktp'];
                $this->nama_lengkap = $data['nama_lengkap'];
                $this->nama_panggilan = $data['nama_panggilan'];
                $this->kelurahan = $data['kelurahan'];
                $this->kecamatan = $data['kecamatan'];
                $this->kota = $data['kota'];
                $this->provinsi = $data['provinsi'];
                $this->no_telp = $data['no_telp'];
                $this->email = $data['email'];
                $this->package_id = $data['package_id'];
                $this->alamat_lengkap = $data['alamat_lengkap'];
            } else {

                return abort(404);
            }

        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->package_id = '';
        $this->nama_lengkap = '';
        $this->nama_panggilan = '';
        $this->kelurahan = '';
        $this->kecamatan = '';
        $this->kota = '';
        $this->provinsi = '';
        $this->no_telp = '';
        $this->email = '';
        $this->alamat_lengkap = '';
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
            'nama_lengkap'   => 'required',
            'nama_panggilan' => 'required',
            'ktp'            => 'required|string|min:16|max:16',
            'no_telp'        => 'required|string|min:9|max:14',
            'email'          => 'required|email|unique:customers',
            'package_id'     => 'required',
            'provinsi'       => 'required',
            'kota'           => 'required',
            'kecamatan'      => 'required',
            'kelurahan'      => 'required',
            'alamat_lengkap' => 'required',
        ]);

        AppCustomer::create([
            'no_pelanggan'   => rand(11111111111,99999999999),
            'nama_lengkap'   => $this->nama_lengkap,
            'nama_panggilan' => $this->nama_panggilan,
            'ktp'            => $this->ktp,
            'no_telp'        => $this->no_telp,
            'email'          => $this->email,
            'package_id'     => $this->package_id,
            'provinsi'       => $this->provinsi,
            'kota'           => $this->kota,
            'kecamatan'      => $this->kecamatan,
            'kelurahan'      => $this->kelurahan,
            'alamat_lengkap' => $this->alamat_lengkap,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Customer Telah Ditambahkan !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'nama_lengkap'   => 'required',
            'nama_panggilan' => 'required',
            'ktp'            => 'required|string|min:16|max:16',
            'no_telp'        => 'required|string|min:9|max:14',
            'email'          => 'required|email|unique:users',
            'package_id'     => 'required',
            'provinsi'       => 'required',
            'kota'           => 'required',
            'kecamatan'      => 'required',
            'kelurahan'      => 'required',
            'alamat_lengkap' => 'required',
        ]);

        $update                 = AppCustomer::find($this->type);
        $update->nama_lengkap   = $this->nama_lengkap;
        $update->nama_panggilan = $this->nama_panggilan;
        $update->ktp            = $this->ktp;
        $update->no_telp        = $this->no_telp;
        $update->email          = $this->email;
        $update->package_id     = $this->package_id;
        $update->provinsi       = $this->provinsi;
        $update->kota           = $this->kota;
        $update->kecamatan      = $this->kecamatan;
        $update->kelurahan      = $this->kelurahan;
        $update->alamat_lengkap = $this->alamat_lengkap;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Customer Telah Diedit !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = AppCustomer::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Customer Telah Dihapus !"]);
        }
    }

    public function render()
    {
        return view(
            'livewire.admin.customer.customer',
            [
                'package' => Package::orderBy('id', 'asc')
                    ->get(),
                'customer' => AppCustomer::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
