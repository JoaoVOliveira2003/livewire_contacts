<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Component;

class MainController extends Component
{
    #[Title('Liveware title')]
    public function render()
    {
        return view('livewire.main-controller');
    }
}
