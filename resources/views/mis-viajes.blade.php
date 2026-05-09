<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">
            Mis Reservaciones
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-black text-white p-4 mb-6 font-bold uppercase text-xs tracking-widest">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white border border-gray-200 overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Folio</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Destino</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Total</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($reservaciones as $reserva)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-black">{{ $reserva->folio }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $reserva->viaje->nombre }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold">
                                    ${{ number_format($reserva->monto_pagado, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-2">
                                    <a href="{{ route('ticket.download', $reserva) }}"
                                        class="text-black font-bold uppercase text-[10px] border border-black px-3 py-1 hover:bg-black hover:text-white transition">
                                        Descargar PDF
                                    </a>

                                    @if($reserva->estado !== 'cancelado')
                                        <form action="{{ route('viajes.cancelar', $reserva) }}" method="POST"
                                            class="inline-block">
                                            @csrf
                                            <button type="submit"
                                                onclick="return confirm('¿Estás seguro de cancelar? Revisa las políticas de reembolso.')"
                                                class="text-red-600 font-bold uppercase text-[10px] border border-red-600 px-3 py-1 hover:bg-red-600 hover:text-white transition">
                                                Cancelar
                                            </button>
                                        </form>
                                    @else
                                        <span
                                            class="text-gray-400 font-bold uppercase text-[10px] border border-gray-400 px-3 py-1 cursor-not-allowed">
                                            Cancelado
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"
                                    class="px-6 py-10 text-center text-gray-400 uppercase text-xs font-bold tracking-widest">
                                    Aún no tienes reservaciones.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>