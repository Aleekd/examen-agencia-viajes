<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Viaje extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'destino_id', 
        'hospedaje_id', 
        'transporte_id', 
        'nombre', 
        'fecha_inicio', 
        'fecha_fin', 
        'precio_total', 
        'capacidad'
    ];

    // Relaciones: Un viaje pertenece a...
    public function destino()
    {
        return $this->belongsTo(Destino::class);
    }

    public function hospedaje()
    {
        return $this->belongsTo(Hospedaje::class);
    }

    public function transporte()
    {
        return $this->belongsTo(Transporte::class);
    }

    // Un viaje puede tener muchas reservaciones de clientes
    public function reservaciones()
    {
        return $this->hasMany(Reservacion::class);
    }
}