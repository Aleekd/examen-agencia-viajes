<x-mail::message>
# ¡Tu viaje está confirmado! ✈️

Hola, **{{ $reservacion->user->name }}**. Gracias por confiar en nuestra agencia para tu próxima aventura.

<x-mail::panel>
### Resumen de tu Reservación (Folio: {{ $reservacion->folio }}) [cite: 102]
* **Destino:** {{ $reservacion->viaje->destino->nombre }} [cite: 98]
* **Hospedaje:** {{ $reservacion->viaje->hospedaje->nombre }} [cite: 98]
* **Transporte:** {{ $reservacion->viaje->transporte->tipo }} [cite: 98]
* **Fechas:** Del {{ \Carbon\Carbon::parse($reservacion->viaje->fecha_inicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($reservacion->viaje->fecha_fin)->format('d/m/Y') }} [cite: 98]
* **Monto Pagado:** ${{ number_format($reservacion->monto_pagado, 2) }} [cite: 98]
</x-mail::panel>

Ya puedes descargar tu ticket oficial en formato PDF desde tu historial de compras[cite: 102].

<x-mail::button :url="route('mis-viajes')" color="success">
Ver Mis Reservaciones
</x-mail::button>
¡Buen viaje!

Saludos,<br>
{{ config('app.name') }}
</x-mail::message>