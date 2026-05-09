<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hospedaje extends Model
{
    use SoftDeletes;

    protected $fillable = ['destino_id', 'nombre', 'categoria', 'precio_noche', 'habitaciones_disp', 'imagen'];

    // Un hospedaje pertenece a un destino
    public function destino()
    {
        return $this->belongsTo(Destino::class);
    }

    // Un hospedaje puede estar en muchos viajes
    public function viajes()
    {
        return $this->hasMany(Viaje::class);
    }
}