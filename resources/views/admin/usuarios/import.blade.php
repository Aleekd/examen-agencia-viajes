<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase">
            Importación Masiva de Usuarios
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-black text-white p-4 mb-6 font-bold uppercase text-xs">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-8 border border-gray-200">
                <p class="text-sm text-gray-500 mb-6 italic">
                    Sube un archivo .xlsx con las columnas: **nombre**, **correo**, **telefono**.
                </p>

                <form action="{{ route('admin.usuarios.import.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-6">
                        <input type="file" name="file" class="w-full border-gray-300 p-2 border-dashed border-2"
                            required>
                    </div>

                    <button type="submit"
                        class="w-full bg-black text-white py-3 font-bold uppercase tracking-widest hover:bg-gray-800">
                        Procesar Excel
                    </button>
                </form>
            </div>

            <div class="mt-8 bg-white p-8 border border-gray-200 text-center">
                <h3 class="font-bold text-lg uppercase tracking-widest mb-2">Descargar Base de Datos</h3>
                <p class="text-sm text-gray-500 mb-6">Obtén un archivo .xlsx con el registro completo de todos los
                    clientes y administradores del sistema.</p>

                <a href="{{ route('admin.usuarios.export') }}"
                    class="inline-block bg-green-600 text-white px-8 py-3 font-bold uppercase tracking-widest hover:bg-green-700 transition">
                    Exportar Usuarios
                </a>
            </div>
        </div>
    </div>
</x-app-layout>