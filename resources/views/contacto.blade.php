<x-app-layout>
    <div class="max-w-lg mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Contacto</h1>
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-2 mb-4">
                {{ session('success') }}
            </div>
        @endif
        <form action="{{ route('contacto') }}" method="POST">
            @csrf
            <input type="text" name="nombre" placeholder="Tu nombre" class="w-full mb-2 border p-2">
            <input type="email" name="email" placeholder="Tu correo" class="w-full mb-2 border p-2">
            <textarea name="mensaje" placeholder="Tu mensaje" class="w-full mb-2 border p-2"></textarea>
            <button class="bg-blue-500 text-white px-4 py-2">Enviar</button>
        </form>
    </div>
</x-app-layout>
