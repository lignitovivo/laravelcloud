<x-guest-layout>
    <div class="flex flex-col items-center justify-center min-h-screen bg-gray-100">
        <h1 class="text-4xl font-bold mb-6">Pagina Web Adrian R Villazon Ascanio</h1>
        <p class="text-lg text-gray-600 mb-8">Regístrate o inicia sesión para ver mi trabajo</p>

        <div class="flex space-x-4">
            <a href="{{ route('register') }}" 
               class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
               Registrarse
            </a>

            <a href="{{ route('login') }}" 
               class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
               Iniciar Sesión
            </a>
        </div>
    </div>
</x-guest-layout>
