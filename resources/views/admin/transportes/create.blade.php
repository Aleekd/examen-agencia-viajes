<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Registrar Medio de Transporte</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg border border-gray-200 shadow-sm">
                <form action="{{ route('admin.transportes.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Tipo de Transporte -->
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2 tracking-wide text-gray-700">Tipo de Transporte</label>
                            <select name="tipo" class="w-full border-gray-300 rounded-md focus:ring-black focus:border-black" required>
                                <option value="Autobús">Autobús</option>
                                <option value="Avión">Avión</option>
                                <option value="Tren">Tren</option>
                                <option value="Barco">Barco</option>
                            </select>
                        </div>

                        <!-- Fecha de Salida -->
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2 tracking-wide text-gray-700">Fecha de Salida</label>
                            <input type="date" name="fecha_salida" class="w-full border-gray-300 rounded-md focus:ring-black focus:border-black" required>
                        </div>

                        <!-- Origen -->
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2 tracking-wide text-gray-700">Origen</label>
                            <input type="text" name="origen" placeholder="Ciudad de salida" class="w-full border-gray-300 rounded-md focus:ring-black focus:border-black" required>
                        </div>

                        <!-- Destino -->
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2 tracking-wide text-gray-700">Destino</label>
                            <input type="text" name="destino" placeholder="Ciudad de llegada" class="w-full border-gray-300 rounded-md focus:ring-black focus:border-black" required>
                        </div>

                        <!-- Capacidad -->
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2 tracking-wide text-gray-700">Capacidad (Pasajeros)</label>
                            <input type="number" name="capacidad" class="w-full border-gray-300 rounded-md focus:ring-black focus:border-black" required>
                        </div>

                        <!-- Precio -->
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2 tracking-wide text-gray-700">Precio por Persona</label>
                            <input type="number" step="0.01" name="precio" placeholder="0.00" class="w-full border-gray-300 rounded-md focus:ring-black focus:border-black" required>
                        </div>
                    </div>

                    <div class="flex justify-end pt-6 border-t border-gray-100">
                        <a href="{{ route('admin.transportes.index') }}" class="mr-4 text-gray-500 font-bold py-2 uppercase text-xs self-center">Cancelar</a>
                        <button type="submit" class="bg-black text-white px-8 py-2 rounded-md font-bold uppercase text-sm hover:bg-gray-800 transition">
                            Registrar Transporte
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>