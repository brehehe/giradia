<?php

namespace App\Http\Livewire\Admin\Admin;

use Livewire\Component;

class Admin extends Component
{

    public $ip;

    public function mount()
    {
        if (auth()->user()->role == 'Superuser') {

        } else {

            return abort(404);

        }
    }

    public function render()
    {
        return view('livewire.admin.admin.admin')
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
