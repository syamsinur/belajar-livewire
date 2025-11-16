<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;
use App\Livewire\Forms\ContactForm;

#[Title('Contact Page')]
class Contacts extends Component
{
    public ContactForm $form;

    public function createMessage() 
    {
        $this->form->store();

        session()->flash('success', 'Message has been sent.');
    }

    public function render()
    {
        return view('livewire.contacts');
    }
}
