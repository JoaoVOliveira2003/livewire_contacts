<div>
    <div class="text-center">
        <p>Deseja realmente excluir esse contato ?</p>
        <p>Name: <br><strong class="text-white"> {{$contact->name}}</strong></p>
        <p>Email: <br><strong class="text-white">{{$contact->email}}</strong></p>
        <p>Phone: <br><strong class="text-white">{{$contact->phone}}</strong></p>
        <button wire:click="cancel" class="btn btn-primary px-5">Cancelar</button>
        <button wire:click="delete" class="btn btn-danger px-5">Deletar</button>
    </div>
</div>
