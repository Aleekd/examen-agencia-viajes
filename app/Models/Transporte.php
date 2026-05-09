<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transporte extends Model
{
    protected $fillable = ['tipo', 'origen', 'destino', 'capacidad', 'precio', 'fecha_salida'];

    // Relación: Un transporte tiene muchos viajes
    public function viajes()
    {
        return $this->hasMany(Viaje::class);
    }

    // Atributo calculado: Lugares Disponibles
    public function getLugaresDisponiblesAttribute()
    {
        // Contamos las reservaciones que usan este transporte y que NO están canceladas
        $lugaresOcupados = \App\Models\Reservacion::whereHas('viaje', function ($query) {
            $query->where('transporte_id', $this->id);
        })->where('estado', '!=', 'cancelado')->count();

        // Restamos la capacidad total menos los ocupados
        $disponibles = $this->capacidad - $lugaresOcupados;

        // Evitamos que salgan números negativos por si hubo algún error manual
        return $disponibles > 0 ? $disponibles : 0;
    }
}