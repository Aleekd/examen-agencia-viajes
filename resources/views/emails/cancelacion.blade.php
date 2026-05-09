<x-mail::message>
# Confirmación de Cancelación

Hola, {{ $reservacion->user->name }}.

Te confirmamos que la reservación con folio **{{ $reservacion->folio }}** para el destino **{{ $reservacion->viaje->destino->nombre }}** ha sido cancelada exitosamente.

<x-mail::panel>
**Política de Reembolso Aplicable:**
* Cancelaciones con más de 15 días de anticipación: Reembolso del 100%.
* Cancelaciones entre 7 y 14 días: Reembolso del 50%.
* Cancelaciones con menos de 7 días: No hay reembolso.

*Un agente se pondrá en contacto contigo en las próximas 48 horas para procesar la devolución correspondiente al monto pagado de ${{ number_format($reservacion->monto_pagado, 2) }}.*
</x-mail::panel>

Lamentamos que no puedas viajar esta vez. ¡Esperamos verte pronto!

Saludos,<br>
{{ config('app.name') }}
</x-mail::message>