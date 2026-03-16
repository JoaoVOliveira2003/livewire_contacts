<div class="card p-5">
    <p class="mt-3">Contacts</p>
    @if ($contacts->count() === 0)
        <div class="opacity-50">Sem contatos.</div>
    @endif
    @foreach ($contacts as $contact)
        <div class="card p-3 mb-1">
            <div class="row">
                <div class="col">Nome: {{$contact->name}}</div>
                <div class="col">email: {{$contact->email}}</div>
                <div class="col">phone: {{$contact->phone}}</div>
            </div>
        </div>
    @endforeach
</div>
