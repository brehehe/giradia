<?php

namespace App\Http\Livewire\Admin\Pembayaran;

use Livewire\Component;

class Pembayaran extends Component
{
    public function render()
    {
        return view('livewire.admin.pembayaran.pembayaran')->extends('layouts.admin.app')
        ->section('content');
    }
}
