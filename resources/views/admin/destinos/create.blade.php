<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nuevo Destino Turístico') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-8 text-gray-900">
                    <form action="{{ route('admin.destinos.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Nombre -->
                        <div class="mb-6">
                            <label for="nombre" class="block text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">Nombre del Destino</label>
                            <input type="text" name="nombre" id="nombre" class="w-full border-gray-300 focus:border-black focus:ring-black rounded-md shadow-sm" placeholder="Ej. Cancún" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- País -->
                            <div>
                                <label for="pais" class="block text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">País</label>
                                <input type="text" name="pais" id="pais" class="w-full border-gray-300 focus:border-black focus:ring-black rounded-md shadow-sm" placeholder="Ej. México" required>
                            </div>

                            <!-- Precio Base -->
                            <div>
                                <label for="precio_base" class="block text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">Precio Base ($)</label>
                                <input type="number" step="0.01" name="precio_base" id="precio_base" class="w-full border-gray-300 focus:border-black focus:ring-black rounded-md shadow-sm" placeholder="0.00" required>
                            </div>
                        </div>

                        <!-- Descripción -->
                        <div class="mb-6">
                            <label for="descripcion" class="block text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">Descripción</label>
                            <textarea name="descripcion" id="descripcion" rows="3" class="w-full border-gray-300 focus:border-black focus:ring-black rounded-md shadow-sm" placeholder="Breve reseña del destino..."></textarea>
                        </div>

                        <div class="mb-6 border-t pt-4 border-gray-100">
    <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">Galería de Imágenes (Puedes seleccionar varias)</label>
    <input type="file" name="imagenes[]" multiple accept="image/*" class="w-full border-gray-300 p-2 border-dashed border-2 bg-gray-50 cursor-pointer">
    <p class="text-xs text-gray-400 mt-1">Formatos permitidos: JPG, PNG, WEBP. Máx 2MB por foto.</p>
</div>

                        <div class="flex items-center justify-end mt-4 border-t pt-6">
                            <a href="{{ route('admin.destinos.index') }}" class="text-sm text-gray-600 hover:text-black mr-4 uppercase font-bold">Cancelar</a>
                            <button type="submit" class="bg-black text-white px-6 py-2 rounded-md text-sm uppercase font-bold hover:bg-gray-800 transition">
                                Guardar Destino
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>