<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Title('Users Page')]
#[Layout('components.layouts.app')]
class Users extends Component
{
    public function render()
    {
        return view('livewire.users');
    }
}
