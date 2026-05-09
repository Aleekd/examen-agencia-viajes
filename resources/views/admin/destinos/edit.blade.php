<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Destino: {{ $destino->nombre }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 border border-gray-200">
                <form action="{{ route('admin.destinos.update', $destino) }}" method="POST">
                    @csrf
                    @method('PUT') <!-- OBLIGATORIO para editar en Laravel -->

                    <div class="mb-6">
                        <label class="block text-sm font-bold uppercase mb-2">Nombre</label>
                        <input type="text" name="nombre" value="{{ $destino->nombre }}" class="w-full border-gray-300 rounded-md" required>
                    </div>

                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">País</label>
                            <input type="text" name="pais" value="{{ $destino->pais }}" class="w-full border-gray-300 rounded-md" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Precio Base</label>
                            <input type="number" step="0.01" name="precio_base" value="{{ $destino->precio_base }}" class="w-full border-gray-300 rounded-md" required>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-black text-white px-6 py-2 font-bold uppercase text-sm">Actualizar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>