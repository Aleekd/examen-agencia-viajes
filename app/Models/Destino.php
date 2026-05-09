<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Destino extends Model
{
    use SoftDeletes;

    protected $fillable = ['nombre', 'pais', 'descripcion', 'imagen', 'precio_base', 'activo'];

    // Un destino tiene muchos hospedajes
    public function hospedajes()
    {
        return $this->hasMany(Hospedaje::class);
    }

    // Un destino tiene muchos viajes (paquetes) asociados
    public function viajes()
    {
        return $this->hasMany(Viaje::class);
    }

    public function imagenes()
{
    return $this->hasMany(DestinoImagen::class);
}
}