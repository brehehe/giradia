<?php

namespace App\Http\Livewire\Main\TentangKami;

use App\Category;
use App\SubCategory;
use Livewire\Component;

class TentangKami extends Component
{
    public function render()
    {
        return view('livewire.main.tentang-kami.tentang-kami',
            [
                'category' => Category::get(),
                'subcategory' => SubCategory::get(),
            ])
            ->extends('layouts.main.app')
            ->section('content');
    }
}
