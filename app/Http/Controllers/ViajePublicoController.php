<?php

namespace App\Http\Controllers;

use App\Models\Viaje;
use Illuminate\Http\Request;
use App\Models\Reservacion;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Mail\ConfirmacionCompra;
use Illuminate\Support\Facades\Mail;
use App\Mail\CancelacionViaje;

class ViajePublicoController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
{
    
    $query = \App\Models\Viaje::with(['destino', 'hospedaje']);

    
    $query->when($request->pais, function ($q, $pais) {
        return $q->whereHas('destino', function ($qDestino) use ($pais) {
            $qDestino->where('pais', 'like', '%' . $pais . '%');
        });
    });

    
    $query->when($request->precio_max, function ($q, $precio) {
        return $q->where('precio_total', '<=', $precio);
    });

    
    if ($request->has('disponibles')) {
        $query->where('capacidad', '>', 0);
    }

    
    $viajes = $query->get();

   
    $paises = \App\Models\Destino::select('pais')->distinct()->pluck('pais');

    return view('catalogo', compact('viajes', 'paises'));
}

    public function show(Viaje $viaje)
    {
        return view('viaje-detalle', compact('viaje'));
    }

    public function comprar(Viaje $viaje)
{
    
    $reservacion = Reservacion::create([
        'user_id' => Auth::id(),
        'viaje_id' => $viaje->id,
        'folio' => strtoupper(Str::random(8)), 
        'estado' => 'confirmado',
        'monto_pagado' => $viaje->precio_total,
    ]);
    Mail::to(Auth::user()->email)->send(new ConfirmacionCompra($reservacion));

   
    return redirect()->route('mis-viajes')->with('success', '¡Compra realizada con éxito! Tu folio es: ' . $reservacion->folio);
}

public function cancelar(Reservacion $reservacion)
{
    // Seguridad: Verificar que la reserva sea del usuario actual
    if ($reservacion->user_id !== \Illuminate\Support\Facades\Auth::id()) {
        abort(403);
    }

    // Cambiar el estado a cancelado
    $reservacion->update(['estado' => 'cancelado']);

    // Enviar el correo de cancelación
    Mail::to($reservacion->user->email)->send(new CancelacionViaje($reservacion));

    return redirect()->back()->with('success', 'Tu reservación ha sido cancelada. Revisa tu correo para detalles del reembolso.');
}

public function destinos()
{
    // Traemos los destinos con su galería de imágenes
    $destinos = \App\Models\Destino::with('imagenes')->get();
    return view('catalogo_destinos', compact('destinos'));
}

public function hospedajes()
{
    // Traemos los hospedajes y a qué destino pertenecen
    $hospedajes = \App\Models\Hospedaje::with('destino')->get();
    return view('catalogo_hospedajes', compact('hospedajes'));
}

public function transportes()
{
    $transportes = \App\Models\Transporte::all();
    return view('catalogo_transportes', compact('transportes'));
}
}