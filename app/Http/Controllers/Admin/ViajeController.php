<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Viaje;
use App\Models\Destino;
use App\Models\Hospedaje;
use App\Models\Transporte;
use Illuminate\Http\Request;

class ViajeController extends Controller
{
    public function index()
    {
        // Cargamos las relaciones para mostrar los nombres en la tabla
        $viajes = Viaje::with(['destino', 'hospedaje', 'transporte'])->get();
        return view('admin.viajes.index', compact('viajes'));
    }

    public function create()
    {
        $destinos = Destino::all();
        $hospedajes = Hospedaje::all();
        $transportes = Transporte::all();
        return view('admin.viajes.create', compact('destinos', 'hospedajes', 'transportes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'destino_id' => 'required|exists:destinos,id',
            'hospedaje_id' => 'required|exists:hospedajes,id',
            'transporte_id' => 'nullable|exists:transportes,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'precio_total' => 'required|numeric|min:0',
            'capacidad' => 'required|integer|min:1',
        ]);

        Viaje::create($request->all());
        return redirect()->route('admin.viajes.index')->with('success', 'Paquete de viaje creado.');
    }

    public function update(Request $request, Viaje $viaje)
{
    $request->validate([
        'nombre' => 'required|string',
        'precio_total' => 'required|numeric',
    ]);

    $viaje->update($request->all());
    return redirect()->route('admin.viajes.index')->with('success', 'Paquete actualizado.');
}

public function destroy($id)
{
    // Buscamos el registro y lo eliminamos (Soft Delete)
    $registro = Viaje::findOrFail($id);
    $registro->delete(); 

    return redirect()->back()->with('success', 'Registro eliminado correctamente.');
}
}