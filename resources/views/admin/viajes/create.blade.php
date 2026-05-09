<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Armar Nuevo Paquete de Viaje</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg border border-gray-200 shadow-sm">
                <form action="{{ route('admin.viajes.store') }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-sm font-bold uppercase mb-2">Nombre del Paquete (Ej. Verano en Cancún)</label>
                        <input type="text" name="nombre" class="w-full border-gray-300 rounded-md focus:ring-black focus:border-black" required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <!-- Selección de Destino -->
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Destino</label>
                            <select name="destino_id" class="w-full border-gray-300 rounded-md" required>
                                <option value="">Seleccionar...</option>
                                @foreach($destinos as $destino)
                                    <option value="{{ $destino->id }}">{{ $destino->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Selección de Hospedaje -->
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Hospedaje</label>
                            <select name="hospedaje_id" class="w-full border-gray-300 rounded-md" required>
                                <option value="">Seleccionar...</option>
                                @foreach($hospedajes as $hospedaje)
                                    <option value="{{ $hospedaje->id }}">{{ $hospedaje->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Selección de Transporte -->
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Transporte</label>
                            <select name="transporte_id" class="w-full border-gray-300 rounded-md">
                                <option value="">Ninguno / Por cuenta propia</option>
                                @foreach($transportes as $transporte)
                                    <option value="{{ $transporte->id }}">{{ $transporte->tipo }} ({{ $transporte->origen }} - {{ $transporte->destino }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Fecha Inicio</label>
                            <input type="date" name="fecha_inicio" class="w-full border-gray-300 rounded-md" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Fecha Fin</label>
                            <input type="date" name="fecha_fin" class="w-full border-gray-300 rounded-md" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Precio Total</label>
                            <input type="number" step="0.01" name="precio_total" class="w-full border-gray-300 rounded-md" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Cupo (Personas)</label>
                            <input type="number" name="capacidad" class="w-full border-gray-300 rounded-md" required>
                        </div>
                    </div>

                    <div class="flex justify-end pt-6 border-t">
                        <button type="submit" class="bg-black text-white px-10 py-2 rounded-md font-bold uppercase text-sm hover:bg-gray-800 transition">
                            Publicar Paquete
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>