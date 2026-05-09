<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">
            Nuestros Hospedajes
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex flex-wrap justify-center gap-4 mb-8 mt-6">
                <a href="{{ route('catalogo') }}" class="px-6 py-2 font-bold uppercase text-xs border border-black transition {{ request()->routeIs('catalogo') ? 'bg-black text-white' : 'bg-white text-black hover:bg-gray-100' }}">
                    Paquetes de Viaje
                </a>
                <a href="{{ route('catalogo.destinos') }}" class="px-6 py-2 font-bold uppercase text-xs border border-black transition {{ request()->routeIs('catalogo.destinos') ? 'bg-black text-white' : 'bg-white text-black hover:bg-gray-100' }}">
                    Destinos
                </a>
                <a href="{{ route('catalogo.hospedajes') }}" class="px-6 py-2 font-bold uppercase text-xs border border-black transition {{ request()->routeIs('catalogo.hospedajes') ? 'bg-black text-white' : 'bg-white text-black hover:bg-gray-100' }}">
                    Hospedajes
                </a>
                <a href="{{ route('catalogo.transportes') }}" class="px-6 py-2 font-bold uppercase text-xs border border-black transition {{ request()->routeIs('catalogo.transportes') ? 'bg-black text-white' : 'bg-white text-black hover:bg-gray-100' }}">
                    Transportes
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($hospedajes as $hospedaje)
                    <div class="bg-white border border-gray-200 shadow-sm p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-4">
                                <span class="bg-black text-white text-[10px] font-bold uppercase px-2 py-1 tracking-widest">
                                    {{ $hospedaje->categoria }}
                                </span>
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">
                                    {{ $hospedaje->destino->nombre }}
                                </span>
                            </div>
                            
                            <h3 class="text-xl font-black text-black uppercase mb-2">{{ $hospedaje->nombre }}</h3>
                            
                            <div class="space-y-2 mb-6">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500 uppercase font-bold text-[10px]">Disponibilidad:</span>
                                    <span class="font-bold {{ $hospedaje->habitaciones_disp > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $hospedaje->habitaciones_disp }} Habitaciones
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            <span class="text-xs text-gray-400 uppercase font-bold block mb-1">Precio por noche</span>
                            <span class="text-2xl font-black text-black">${{ number_format($hospedaje->precio_noche, 2) }}</span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center text-gray-500 font-bold uppercase tracking-widest py-12">
                        No hay hospedajes disponibles en este momento.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>