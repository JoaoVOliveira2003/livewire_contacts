<?php

namespace App\Livewire;

use Livewire\Attributes\Validate;
use Livewire\Component;
use App\Models\Contact;

class EditContact extends Component
{
    #[Validate('required|min:1')]
    public $name;
    #[Validate('required')]
    public $email;
    #[Validate('required')]
    public $phone;

    public Contact $contact;

    public function mount($id)
    {
        $this->contact = Contact::find($id);
        $this->name = $this->contact->name;
        $this->email = $this->contact->email;
        $this->phone = $this->contact->phone;
    }

    public function updateContact()
    {
        $this->validate();

        $contact = Contact::where('name',$this->name)->where('email',$this->email)->where('phone',$this->phone)->first();
        if($contact){
            session()->flash('error','Erro na atualizada');
            return;
        }

        $this->contact->update([
            'name'=>$this->name,
            'email'=>$this->email,
            'phone'=>$this->phone,
        ]);

        return redirect()->route('home');
    }

    public function render()
    {
        return view('livewire.edit-contact');
    }
}
