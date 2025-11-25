
@section('content')
<div class="p-4">
    <input 
        type="text" 
        wire:model.live="search" 
        placeholder="Buscar usuarios..." 
        class="border p-2 w-full mb-3"
    >

    <ul>
        @forelse ($users as $user)
            <li class="py-1 border-b">{{ $user->name }}</li>
        @empty
            <li>No hay resultados...</li>
        @endforelse
    </ul>
</div>
@endsection

