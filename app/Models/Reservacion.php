<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservacion extends Model
{
    // Nombre exacto de la tabla para evitar confusiones de Laravel
    protected $table = 'reservaciones'; 

    protected $fillable = ['user_id', 'viaje_id', 'folio', 'estado', 'monto_pagado'];

    // Una reservación pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Una reservación pertenece a un viaje (paquete)
    public function viaje()
    {
        return $this->belongsTo(Viaje::class);
    }
}