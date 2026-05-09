<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">
            Explora Nuestros Destinos
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($destinos as $destino)
                    <div class="bg-white border border-gray-200 shadow-sm overflow-hidden flex flex-col">
                        @if($destino->imagenes->count() > 0)
                            <img src="{{ asset('storage/' . $destino->imagenes->first()->ruta_imagen) }}" alt="{{ $destino->nombre }}" class="h-48 w-full object-cover">
                        @else
                            <div class="h-48 w-full bg-gray-200 flex items-center justify-center text-gray-400 text-xs font-bold uppercase tracking-widest">Sin imagen</div>
                        @endif
                        
                        <div class="p-6 flex-1 flex flex-col">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">{{ $destino->pais }}</span>
                            <h3 class="text-xl font-black text-black uppercase mb-2">{{ $destino->nombre }}</h3>
                            <p class="text-sm text-gray-600 mb-4 line-clamp-3">{{ $destino->descripcion }}</p>
                            <div class="mt-auto">
                                <span class="text-lg font-bold text-black border-t pt-4 block">Desde ${{ number_format($destino->precio_base, 2) }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center text-gray-500 font-bold uppercase tracking-widest py-12">
                        No hay destinos registrados en este momento.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>