<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use App\Models\Contact;

class Contacts extends Component
{
    use WithPagination;

    public string $search = '';
    public int $contactsPerPage = 5;

    protected $paginationTheme = 'bootstrap';
    #[On('contactAdded')]
    public function contactAdded(){}

public function render()
{
    if ($this->search) {
        $contacts = Contact::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('email', 'like', '%' . $this->search . '%')
            ->orWhere('phone', 'like', '%' . $this->search . '%')
            ->paginate($this->contactsPerPage);
    } else {
        $contacts = Contact::paginate($this->contactsPerPage);
    }

    return view('livewire.contacts', [
        'contacts' => $contacts,
    ]);
}
}