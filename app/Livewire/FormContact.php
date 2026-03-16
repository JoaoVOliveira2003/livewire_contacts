<?php

namespace App\Livewire;

use App\Models\Contact;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Attributes\Validate;

class FormContact extends Component
{
    #[Validate('required|min:1')]
    public $name;
    #[Validate('required')]
    public $email;
    #[Validate('required')]
    public $phone;

    public function newContact()
    {
        $this->validate();

        Contact::firstOrCreate([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ]);

        session()->flash('success', 'Contato criado com sucesso!');
        
        $this->dispatch('contactAdded');

        $this->reset();
    }

    public function render()
    {
        return view('livewire.form-contact');
    }
}
