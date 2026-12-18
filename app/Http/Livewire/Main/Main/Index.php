<?php

namespace App\Http\Livewire\Main\Main;

use App\Customer;
use App\Configuration;
use App\Package;
use App\Detail;
use App\Features;
use App\Advantages;
use App\Category;
use App\Province;
use App\City;
use App\Contact;
use App\District;
use App\Page;
use App\Social;
use App\SubCategory;
use App\Subdistrict;
use Livewire\Component;

class Index extends Component
{
    public $provinsi, $kota, $kecamatan, $kelurahan, $alamat_lengkap;
    public $nama_lengkap, $nama_panggilan, $ktp, $no_telp, $email;

    public $type = 'wilayah', $paket, $judul_modal = 'Wilayah Anda', $view;

    public $prov_id, $city_id, $dis_id, $subdis_id;

    public function render()
    {
        return view(
            'livewire.main.main.index',
            [
                'config'        => Configuration::find(1),
                'paketwifi'     => Package::get(),
                'paketdipilih'  => Package::find($this->paket),
                'pakets'        => Package::where('id', $this->view)->get(),
                'detailpaket'   => Detail::get(),
                'detail'        => Detail::get(),
                'kontak'        => Contact::get(),
                'page'          => Page::get(),
                'features'      => Features::get(),
                'social'        => Social::get(),
                'advantages'    => Advantages::get(),
                'provinces'     => Province::orderBy('prov_name', 'asc')->get(),
                'cities'        => City::orderBy('city_name', 'asc')->where('prov_id', $this->prov_id)->get(),
                'districts'     => District::orderBy('dis_name', 'asc')->where('city_id', $this->city_id)->get(),
                'subdistricts'  => SUbdistrict::orderBy('subdis_name', 'asc')->where('dis_id', $this->dis_id)->get(),
                'category'      => Category::get(),
                'subcategory'   => SubCategory::get(),
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }

    protected $messages = [
        'ktp.required'            => 'Harap isi NIK !',
        'ktp.string'              => 'Harap isi Menggunkan Angka !',
        'ktp.min'                 => 'NIK Min 16 Angka !',
        'ktp.max'                 => 'NIK Max 16 !',
        'nama_lengkap.required'   => 'Harap isi Nama Lengkap !',
        'nama_panggilan.required' => 'Harap isi Nama Panggilan !',
        'subdis_id.required'      => 'Harap isi Kelurahan !',
        'dis_id.required'         => 'Harap isi Kecamatan !',
        'city_id.required'        => 'Harap isi Kota !',
        'prov_id.required'        => 'Harap isi Provinsi !',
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

    public function resetInputFields()
    {
        $this->reset(['view', 'paket']);
    }

    public function close()
    {
        $this->resetInputFields();
    }


    public function back()
    {
        if ($this->type == 'data') {

            $this->type        = 'wilayah';
            $this->judul_modal = 'Wilayah Anda';
        } elseif ($this->type == 'detail') {

            $this->type        = 'data';
            $this->judul_modal = 'Data Anda';
        }
    }

    public function modal($id)
    {
        $this->paket = $id;
    }

    public function view($id)
    {
        $this->view = $id;
    }

    public function form()
    {
        if ($this->type == 'wilayah') {

            $this->validate([
                'prov_id'        => 'required',
                'city_id'        => 'required',
                'dis_id'         => 'required',
                'subdis_id'      => 'required',
                'alamat_lengkap' => 'required',
            ]);

            $this->type        = 'data';
            $this->judul_modal = 'Data Anda';

            $checkprov   = Province::where('prov_id', $this->prov_id)->first();
            $checkcity   = City::where('city_id', $this->city_id)->first();
            $checkdis    = District::where('dis_id', $this->dis_id)->first();
            $checksubdis = SUbdistrict::where('subdis_id', $this->subdis_id)->first();

            $this->provinsi  = $checkprov->prov_name;
            $this->kota      = $checkcity->city_name;
            $this->kecamatan = $checkdis->dis_name;
            $this->kelurahan = $checksubdis->subdis_name;
        } elseif ($this->type == 'data') {

            $this->validate([
                'nama_lengkap'   => 'required',
                'nama_panggilan' => 'required',
                'ktp'            => 'required|string|min:16|max:16',
                'no_telp'        => 'required|string|min:9|max:14',
                'email'          => 'required|email|unique:customers',
            ]);

            $this->type        = 'detail';
            $this->judul_modal = 'Detail Data';
        } elseif ($this->type == 'detail') {

            Customer::create([
                'no_pelanggan'   => rand(11111111111, 99999999999),
                'nama_lengkap'   => $this->nama_lengkap,
                'nama_panggilan' => $this->nama_panggilan,
                'ktp'            => $this->ktp,
                'no_telp'        => $this->no_telp,
                'email'          => $this->email,
                'package_id'     => $this->paket,
                'provinsi'       => $this->provinsi,
                'kota'           => $this->kota,
                'kecamatan'      => $this->kecamatan,
                'kelurahan'      => $this->kelurahan,
                'alamat_lengkap' => $this->alamat_lengkap,
            ]);

            $this->type        = 'selesai';
            $this->judul_modal = 'Selesai';
        }
    }
}
