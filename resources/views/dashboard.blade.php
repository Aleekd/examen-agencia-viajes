<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bienvenido al Panel') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-2">¡Hola, {{ Auth::user()->name }}!</h3>
                    
                    @if(Auth::user()->role === 'admin')
                        <p class="text-gray-600">Desde aquí puedes gestionar los destinos, hospedajes, transportes y paquetes de viaje de la agencia.</p>
                    @else
                        <p class="text-gray-600">Explora nuestro catálogo de destinos y prepárate para tu próxima aventura.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>