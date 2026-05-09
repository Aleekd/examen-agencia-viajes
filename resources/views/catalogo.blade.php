<x-app-layout>
    <x-slot name="header">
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
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">
            Próximos Destinos
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8 bg-gray-50 p-6 border border-gray-200 shadow-sm">
    <form action="{{ route('catalogo') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">País</label>
            <select name="pais" class="w-full border-gray-300 rounded-md text-sm focus:ring-black focus:border-black">
                <option value="">Todos los destinos</option>
                @foreach($paises as $pais)
                    <option value="{{ $pais }}" {{ request('pais') == $pais ? 'selected' : '' }}>
                        {{ $pais }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Precio Máximo ($)</label>
            <input type="number" name="precio_max" value="{{ request('precio_max') }}" placeholder="Ej. 5000" class="w-full border-gray-300 rounded-md text-sm focus:ring-black focus:border-black">
        </div>

        <div class="flex items-center pb-2">
            <input type="checkbox" name="disponibles" value="1" {{ request('disponibles') ? 'checked' : '' }} class="border-gray-300 rounded text-black focus:ring-black h-5 w-5">
            <label class="ml-2 text-sm font-bold text-gray-700 uppercase">Solo con lugares</label>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="w-full bg-black text-white font-bold uppercase text-xs py-3 rounded-md hover:bg-gray-800 transition">Filtrar</button>
            <a href="{{ route('catalogo') }}" class="w-full bg-white text-center text-black border border-black font-bold uppercase text-xs py-3 rounded-md hover:bg-gray-100 transition">Limpiar</a>
        </div>
    </form>
</div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($viajes as $viaje)
                    <div class="bg-white overflow-hidden border border-gray-200 shadow-sm hover:shadow-md transition-shadow duration-300">
                        <!-- Imagen representativa (puedes usar una por defecto por ahora) -->
                        <div class="h-48 bg-gray-100 flex items-center justify-center border-b border-gray-100">
                            <span class="text-gray-400 font-bold uppercase tracking-tighter text-2xl">
                                {{ $viaje->destino->nombre }}
                            </span>
                        </div>
                        
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-lg font-bold text-gray-900 uppercase">{{ $viaje->nombre }}</h3>
                                <span class="bg-gray-100 text-gray-600 text-[10px] font-bold px-2 py-1 rounded uppercase">
                                    {{ $viaje->destino->pais }}
                                </span>
                            </div>
                            
                            <p class="text-sm text-gray-500 mb-4 line-clamp-2">
                                Disfruta de una estancia en {{ $viaje->hospedaje->nombre }} del {{ $viaje->fecha_inicio }} al {{ $viaje->fecha_fin }}.
                            </p>

                            <div class="flex justify-between items-center border-t border-gray-100 pt-4">
                                <div>
                                    <span class="text-xs text-gray-400 block uppercase font-bold">Precio Total</span>
                                    <span class="text-xl font-extrabold text-black">${{ number_format($viaje->precio_total, 2) }}</span>
                                </div>
                                <a href="{{ route('viajes.show', $viaje) }}" class="bg-black text-white px-4 py-2 text-xs font-bold uppercase tracking-wider hover:bg-gray-800 transition">
                                    Ver Detalle
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>