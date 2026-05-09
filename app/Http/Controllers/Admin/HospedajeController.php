<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hospedaje;
use App\Models\Destino; // Importante para el select
use Illuminate\Http\Request;

class HospedajeController extends Controller
{
    public function index()
    {
        // Usamos with('destino') para evitar el problema de consultas N+1
        $hospedajes = Hospedaje::with('destino')->get();
        return view('admin.hospedajes.index', compact('hospedajes'));
    }

    public function create()
    {
        $destinos = Destino::all(); // Traemos los destinos para el formulario
        return view('admin.hospedajes.create', compact('destinos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'destino_id' => 'required|exists:destinos,id',
            'categoria' => 'required|string',
            'precio_noche' => 'required|numeric|min:0',
            'habitaciones_disp' => 'required|integer|min:1',
        ]);

        Hospedaje::create($request->all());
        return redirect()->route('admin.hospedajes.index')->with('success', 'Hospedaje registrado.');
    }

    public function update(Request $request, Hospedaje $hospedaje)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'destino_id' => 'required|exists:destinos,id',
        'categoria' => 'required|string',
        'precio_noche' => 'required|numeric|min:0',
        'habitaciones_disp' => 'required|integer|min:1',
    ]);

    $hospedaje->update($request->all());
    return redirect()->route('admin.hospedajes.index')->with('success', 'Hospedaje actualizado.');
}

public function destroy($id)
{
    // Buscamos el registro y lo eliminamos (Soft Delete)
    $registro = Hospedaje::findOrFail($id);
    $registro->delete(); 

    return redirect()->back()->with('success', 'Registro eliminado correctamente.');
}
}