<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 20px; }
        .folio { font-size: 24px; font-weight: bold; margin-top: 10px; }
        .section { margin-top: 30px; }
        .section-title { font-size: 12px; font-weight: bold; text-transform: uppercase; color: #888; border-bottom: 1px solid #eee; }
        .content { font-size: 16px; margin-top: 10px; }
        .footer { margin-top: 50px; text-align: center; font-size: 10px; color: #aaa; }
    </style>
</head>
<body>
    <div class="header">
        <h1>AGENCIA DE VIAJES</h1>
        <div class="section-title">Folio de Reservación</div>
        <div class="folio">{{ $reservacion->folio }}</div>
    </div>

    <div class="section">
        <div class="section-title">Datos del Viajero</div>
        <div class="content">
            <strong>Nombre:</strong> {{ $reservacion->user->name }}<br>
            <strong>Correo:</strong> {{ $reservacion->user->email }}<br>
            <strong>Teléfono:</strong> {{ $reservacion->user->phone ?? 'N/A' }}
        </div>
    </div>

    <div class="section">
        <div class="section-title">Detalle del Paquete</div>
        <div class="content">
            <strong>Destino:</strong> {{ $reservacion->viaje->destino->nombre }} ({{ $reservacion->viaje->destino->pais }})<br>
            <strong>Hospedaje:</strong> {{ $reservacion->viaje->hospedaje->nombre }}<br>
            <strong>Transporte:</strong> {{ $reservacion->viaje->transporte->tipo ?? 'No incluido' }}<br>
            <strong>Fecha:</strong> Del {{ $reservacion->viaje->fecha_inicio }} al {{ $reservacion->viaje->fecha_fin }}
        </div>
    </div>

    <div class="section" style="text-align: right;">
        <div class="section-title">Total Pagado</div>
        <div class="content" style="font-size: 28px; font-weight: bold;">
            ${{ number_format($reservacion->monto_pagado, 2) }}
        </div>
    </div>

    <div class="footer">
        Este documento es un comprobante oficial de reservación.<br>
        Agencia de Viajes - 2026
    </div>
</body>
</html>