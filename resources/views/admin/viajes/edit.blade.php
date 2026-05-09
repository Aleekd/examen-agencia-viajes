<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Paquete: {{ $viaje->nombre }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 border border-gray-200">
                <form action="{{ route('admin.viajes.update', $viaje) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-6">
                        <label class="block text-sm font-bold uppercase mb-2">Nombre del Paquete</label>
                        <input type="text" name="nombre" value="{{ $viaje->nombre }}" class="w-full border-gray-300 rounded-md">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-bold uppercase mb-2">Precio Total</label>
                        <input type="number" step="0.01" name="precio_total" value="{{ $viaje->precio_total }}" class="w-full border-gray-300 rounded-md">
                    </div>
                    <button type="submit" class="bg-black text-white px-6 py-2 font-bold uppercase text-sm">Actualizar Paquete</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>