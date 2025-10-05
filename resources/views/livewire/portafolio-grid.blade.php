<div>
    <div class="mb-4">
        <button wire:click="$set('categoria','')" class="px-3 py-1 bg-gray-200">Todos</button>
        <button wire:click="$set('categoria','Branding')" class="px-3 py-1 bg-gray-200">Branding</button>
        <button wire:click="$set('categoria','Web')" class="px-3 py-1 bg-gray-200">Web</button>
    </div>

    <div class="grid grid-cols-3 gap-4">
        @foreach($proyectos as $p)
            <div class="border p-2 rounded shadow">
                <img src="{{ asset('storage/'.$p->imagen) }}" alt="{{ $p->titulo }}" class="w-full h-40 object-cover">
                <h3 class="font-bold mt-2">{{ $p->titulo }}</h3>
                <p class="text-sm">{{ $p->descripcion }}</p>
            </div>
        @endforeach
    </div>
</div>
