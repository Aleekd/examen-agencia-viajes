<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nuevo Hospedaje</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg border border-gray-200">
                <form action="{{ route('admin.hospedajes.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Nombre -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold uppercase mb-2">Nombre del Hotel/Hostal</label>
                            <input type="text" name="nombre" class="w-full border-gray-300 rounded-md focus:ring-black focus:border-black" required>
                        </div>

                        <!-- Destino (Relación) -->
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Ubicación (Destino)</label>
                            <select name="destino_id" class="w-full border-gray-300 rounded-md focus:ring-black focus:border-black" required>
                                <option value="">Selecciona un destino...</option>
                                @foreach($destinos as $destino)
                                    <option value="{{ $destino->id }}">{{ $destino->nombre }} ({{ $destino->pais }})</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Categoría -->
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Categoría</label>
                            <select name="categoria" class="w-full border-gray-300 rounded-md focus:ring-black focus:border-black" required>
                                <option value="Hotel">Hotel</option>
                                <option value="Hostal">Hostal</option>
                                <option value="Resort">Resort</option>
                            </select>
                        </div>

                        <!-- Precio -->
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Precio por Noche</label>
                            <input type="number" step="0.01" name="precio_noche" class="w-full border-gray-300 rounded-md" required>
                        </div>

                        <!-- Habitaciones -->
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Habitaciones Disponibles</label>
                            <input type="number" name="habitaciones_disp" class="w-full border-gray-300 rounded-md" required>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t">
                        <button type="submit" class="bg-black text-white px-6 py-2 rounded-md font-bold uppercase text-sm">Guardar Hospedaje</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>