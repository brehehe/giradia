<?php

namespace App\Http\Livewire\Main\Portfolio;

use App\Category;
use App\Filter;
use App\Portfolio as AppPortfolio;
use App\SubCategory;
use Livewire\Component;

class Portfolio extends Component
{
    public function render()
    {
        return view(
            'livewire.main.portfolio.portfolio',
            [
                'filter' => Filter::get(),
                'foto' => AppPortfolio::get(),
                'category'      => Category::get(),
                'subcategory'   => SubCategory::get(),
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}
