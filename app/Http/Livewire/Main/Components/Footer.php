<?php

namespace App\Http\Livewire\Main\Components;

use App\Configuration as AppConfiguration;
use App\Contact;
use App\Live;
use App\Social;
use Livewire\Component;

class Footer extends Component
{
    public function render()
    {
        return view(
            'livewire.main.components.footer',
            [
                'config'        => AppConfiguration::find(1),
                'alamat'        => Live::get(),
                'kontak'        => Contact::get(),
                'social'        => Social::get(),
            ]
        );
    }
}
