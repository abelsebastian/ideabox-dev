<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Base extends Component
{
    public $component, $title;

    public function componentParams(){
        return [];
    }

    public function render()
    {
        return view('livewire.base');
    }
}
