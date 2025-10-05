<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Mis Publicidades</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($portafolios as $p)
                <div class="border rounded-lg shadow p-4">
                    <img src="{{ asset('storage/'.$p->imagen) }}" alt="{{ $p->titulo }}" class="w-full h-40 object-cover mb-3">
                    <h2 class="text-xl font-semibold">{{ $p->titulo }}</h2>
                    <p class="text-gray-600">{{ $p->descripcion }}</p>
                    <span class="text-sm text-blue-500">{{ $p->categoria }}</span>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
