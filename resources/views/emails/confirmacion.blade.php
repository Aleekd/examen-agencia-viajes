<x-mail::message>
# ¡Tu viaje está confirmado! ✈️

Hola, **{{ $reservacion->user->name }}**. Gracias por confiar en nuestra agencia para tu próxima aventura.

<x-mail::panel>
### Resumen de tu Reservación (Folio: {{ $reservacion->folio }})
* **Destino:** {{ $reservacion->viaje->destino->nombre }}
* **Hospedaje:** {{ $reservacion->viaje->hospedaje->nombre }}
* **Transporte:** {{ $reservacion->viaje->transporte->tipo }}
* **Fechas:** Del {{ \Carbon\Carbon::parse($reservacion->viaje->fecha_inicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($reservacion->viaje->fecha_fin)->format('d/m/Y') }}
* **Monto Pagado:** ${{ number_format($reservacion->monto_pagado, 2) }}
</x-mail::panel>

Ya puedes descargar tu ticket oficial en formato PDF desde tu historial de compras[cite: 102].

<x-mail::button :url="route('mis-viajes')" color="success">
Ver Mis Reservaciones
</x-mail::button>
¡Buen viaje!

Saludos,<br>
{{ config('app.name') }}
</x-mail::message>