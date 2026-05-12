<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.study')]
#[Title('Inicio')]
class Welcome extends Component
{
    public function render()
    {
        return view('livewire.welcome');
    }
}
