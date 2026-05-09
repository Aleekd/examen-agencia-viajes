<?php

namespace App\Http\Controllers;

use App\Models\Reservacion;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function download(Reservacion $reservacion)
    {
        // Seguridad: Verificar que la reservación pertenezca al usuario logueado
        if ($reservacion->user_id !== Auth::id()) {
            abort(403);
        }

        // Cargar relaciones necesarias
        $reservacion->load(['viaje.destino', 'viaje.hospedaje', 'viaje.transporte', 'user']);

        // Generar el PDF usando una vista dedicada
        $pdf = Pdf::loadView('tickets.pdf', compact('reservacion'))
                  ->setPaper('a4', 'portrait'); // Tamaño A4 según RF-28

        return $pdf->download('Ticket-'.$reservacion->folio.'.pdf');
    }
}