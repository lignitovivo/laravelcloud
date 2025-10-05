<x-app-layout>
    <div class="bg-gray-100">
        <!-- Banner -->
        <section class="relative bg-blue-600 text-white py-16 text-center">
            <img class="mx-auto rounded-full w-32 h-32 mb-4" src="https://via.placeholder.com/150" alt="Foto Perfil">
            <h1 class="text-4xl font-bold">Adrián Villazón</h1>
            <p class="text-xl">Diseñador Gráfico & Estudiante de Ingeniería de Sistemas</p>
        </section>

        <!-- Proyectos -->
        <section class="py-12 bg-white text-center">
            <h2 class="text-3xl font-semibold mb-6">Mis Proyectos</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 max-w-6xl mx-auto px-6">
                <a href="{{ route('portafolios.index') }}"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Ver todos los proyectos
                </a>
            </div>
            <div class="mt-6">
                <a href="{{ route('portafolios.index') }}"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Ver todos los proyectos
                </a>
            </div>
        </section>

        <!-- Sobre mí -->
        <section class="py-12 bg-gray-100 text-center">
            <h2 class="text-3xl font-semibold mb-6">Sobre Mí</h2>
            <div class="max-w-3xl mx-auto flex flex-col md:flex-row items-center space-y-6 md:space-y-0 md:space-x-6">
                <img class="rounded-lg w-40 h-40 object-cover shadow-md" src="https://via.placeholder.com/150"
                    alt="Sobre mí foto">
                <p class="text-lg text-gray-700 text-justify">
                    Soy un apasionado del diseño gráfico con un fuerte interés en el desarrollo de software.
                    Actualmente estudio Ingeniería de Sistemas y combino mis conocimientos técnicos con la creatividad
                    visual
                    para crear experiencias digitales atractivas. Me encanta aprender nuevas tecnologías y trabajar en
                    proyectos innovadores.
                </p>
            </div>
        </section>

        <!-- Contacto -->
        <section class="py-12 bg-white text-center">
            <h2 class="text-3xl font-semibold mb-6">Contacto</h2>
            <a href="{{ route('contacto') }}" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                Ir a Contacto
            </a>
        </section>
    </div>
</x-app-layout>