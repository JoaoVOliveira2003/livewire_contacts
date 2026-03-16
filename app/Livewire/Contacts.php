<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Contact;
use Livewire\Attributes\On;

class Contacts extends Component
{
    public $contacts;

    public function mount(){
        $this->updateContacts();
    }

    #[On('contactAdded')]
    public function contactAdded(){
        $this->updateContacts();
    }

    private function updateContacts(){
      $this->contacts = Contact::all();
    }

    
    public function render()
    {
        return view('livewire.contacts');
    }
}
