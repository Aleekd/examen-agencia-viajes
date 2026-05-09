<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">
            Medios de Transporte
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

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($transportes as $transporte)
                    <div class="bg-gray-50 border border-gray-200 p-6 relative overflow-hidden group">
                        <div class="absolute -right-4 -top-4 text-gray-100 text-6xl font-black uppercase italic group-hover:text-gray-200 transition">
                            {{ substr($transporte->tipo, 0, 1) }}
                        </div>

                        <div class="relative z-10">
                            <h3 class="text-lg font-black text-black uppercase mb-1">{{ $transporte->tipo }}</h3>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">
                                {{ $transporte->origen }} <span class="text-black mx-1">→</span> {{ $transporte->destino }}
                            </p>

                            <div class="space-y-3 mb-6">
                                <div class="flex items-center text-xs">
                                    <span class="font-bold uppercase text-gray-500 mr-2">Capacidad:</span>
                                    <span class="text-black font-black">{{ $transporte->capacidad }} Pasajeros</span>
                                </div>
                                <div class="flex items-center text-xs">
                                    <span class="font-bold uppercase text-gray-500 mr-2">Salida:</span>
                                    <span class="text-black font-black">{{ \Carbon\Carbon::parse($transporte->fecha_salida)->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-gray-200">
                                <span class="text-[10px] text-gray-400 uppercase font-bold block">Tarifa por persona</span>
                                <span class="text-xl font-black text-black">${{ number_format($transporte->precio, 2) }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center text-gray-500 font-bold uppercase tracking-widest py-12">
                        No hay transportes registrados.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>