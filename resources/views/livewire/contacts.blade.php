<div class="card p-5">
    <div class="d-flex justify-content-between mb-3">
        <p class="mt-3">Contacts</p>
        <div class="d-flex gap-2 align-items-center">
            <span>Search:</span>
            <input type="text" wire:model.live="search" class="form-control form-control-sm">
        </div>
    </div>
    @if ($contacts->count() === 0)
        <div class="opacity-50">Sem contatos.</div>
    @endif
    @foreach ($contacts as $contact)
        <div class="card p-3 mb-1">
            <div class="row">
                <div class="col">Nome: {{ $contact->name }}</div>
                <div class="col">email: {{ $contact->email }}</div>
                <div class="col">phone: {{ $contact->phone }}</div>
                <div class="col"><a class="btn btn-danger btn-sm"
                        href="{{ route('contacts.edit', ['id' => $contact->id]) }}">Editar</a></div>
                <div class="col"><a class="btn btn-danger btn-sm"
                        href="{{ route('contacts.delete', ['id' => $contact->id]) }}">Delete</a></div>
            </div>
        </div>
    @endforeach
    <div>
        {{ $contacts->links() }}
    </div>
</div>
