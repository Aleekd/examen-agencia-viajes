<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Hospedaje: {{ $hospedaje->nombre }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 border border-gray-200 shadow-sm">
                <form action="{{ route('admin.hospedajes.update', $hospedaje) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold uppercase mb-2">Nombre</label>
                            <input type="text" name="nombre" value="{{ $hospedaje->nombre }}" class="w-full border-gray-300 rounded-md" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Destino</label>
                            <select name="destino_id" class="w-full border-gray-300 rounded-md">
                                @foreach(\App\Models\Destino::all() as $destino)
                                    <option value="{{ $destino->id }}" {{ $hospedaje->destino_id == $destino->id ? 'selected' : '' }}>{{ $destino->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Precio/Noche</label>
                            <input type="number" step="0.01" name="precio_noche" value="{{ $hospedaje->precio_noche }}" class="w-full border-gray-300 rounded-md" required>
                        </div>
                    </div>
                    <div class="flex justify-end mt-6 pt-6 border-t">
                        <button type="submit" class="bg-black text-white px-6 py-2 font-bold uppercase text-sm">Actualizar Hospedaje</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>