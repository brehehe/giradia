<?php

namespace App\Http\Livewire\Auth;

use App\User;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class Register extends Component
{
    public $name;
    public $email;
    public $password;
    public $role;
    public $password_confirmation;
    public $registered = 0;

    protected $messages = [
        'name.required' => 'Harap isi Nama / Username !',
        'email.required' => 'Harap isi E-Mail !',
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'password.required' => 'Harap isi Password !',
    ];

    public function mount()
    {
        if (auth()->user()) {

            return redirect('/admin');

        } else {

            // return abort(404);

        }
    }

    public function render()
    {
        return view('livewire.auth.register')
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function register()
    {
        $this->validate([
            'name'      => 'required',
            'email'     => 'required|email|unique:users',
            'password'  => 'required'
        ]);

        User::create([
            'name'      => $this->name,
            'email'     => $this->email,
            'password'  => Hash::make($this->password),
            'role'      => 'Superuser',
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 1500, 'type' => 'success', 'message' => "Akun Anda Telah Terdaftar!"
            ]);
        $this->registered = 1;
    }
}
