<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Transporte</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 border border-gray-200">
                <form action="{{ route('admin.transportes.update', $transporte) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Origen</label>
                            <input type="text" name="origen" value="{{ $transporte->origen }}" class="w-full border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-bold uppercase mb-2">Destino</label>
                            <input type="text" name="destino" value="{{ $transporte->destino }}" class="w-full border-gray-300 rounded-md">
                        </div>
                    </div>
                    <button type="submit" class="mt-6 bg-black text-white px-6 py-2 font-bold uppercase text-sm">Guardar Cambios</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>