<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase">
            {{ $viaje->nombre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden border border-gray-200 p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <!-- Información del Destino -->
                    <div>
                        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Destino</h3>
                        <p class="text-3xl font-extrabold text-black uppercase mb-4">{{ $viaje->destino->nombre }}</p>
                        <p class="text-gray-600 mb-6">{{ $viaje->destino->descripcion }}</p>

                        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Hospedaje Incluido
                        </h3>
                        <p class="text-lg font-bold text-gray-900">{{ $viaje->hospedaje->nombre }}</p>
                        <p class="text-sm text-gray-500 mb-6">Categoría: {{ $viaje->hospedaje->categoria }}</p>
                    </div>

                    <!-- Detalles del Paquete -->
                    <div class="bg-gray-50 p-6 border border-gray-100">
                        <div class="mb-6">
                            <span class="text-xs font-bold text-gray-400 uppercase">Fechas del Viaje</span>
                            <p class="text-gray-900 font-medium">{{ $viaje->fecha_inicio }} al {{ $viaje->fecha_fin }}
                            </p>
                        </div>

                        <div class="mb-6">
                            <span class="text-xs font-bold text-gray-400 uppercase">Transporte</span>
                            <p class="text-gray-900 font-medium">
                                {{ $viaje->transporte ? $viaje->transporte->tipo . ' (' . $viaje->transporte->origen . ')' : 'No incluido' }}
                            </p>
                        </div>

                        <div class="border-t border-gray-200 pt-6 mt-6">
                            <span class="text-xs font-bold text-gray-400 uppercase">Precio por persona</span>
                            <p class="text-4xl font-black text-black">${{ number_format($viaje->precio_total, 2) }}</p>
                        </div>

                        @auth
                            <!-- Si está logueado, puede comprar -->
                            <form action="{{ route('viajes.comprar', $viaje) }}" method="POST" class="mt-8">
                                @csrf
                                <button type="submit"
                                    class="w-full bg-black text-white py-4 font-bold uppercase tracking-widest hover:bg-gray-800 transition">
                                    Confirmar Reservación
                                </button>
                            </form>
                        @else
                            <!-- Si no está logueado, lo mandamos a registrarse -->
                            <div class="mt-8">
                                <p class="text-sm text-gray-500 mb-4 text-center">Inicia sesión para reservar este viaje.
                                </p>
                                <a href="{{ route('register') }}"
                                    class="block w-full bg-black text-white py-4 font-bold uppercase tracking-widest hover:bg-gray-800 transition text-center">
                                    Crear una Cuenta
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>