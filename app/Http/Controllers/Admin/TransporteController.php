<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transporte;
use Illuminate\Http\Request;

class TransporteController extends Controller
{
    public function index()
    {
        $transportes = Transporte::all();
        return view('admin.transportes.index', compact('transportes'));
    }

    public function create()
    {
        return view('admin.transportes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required|string',
            'origen' => 'required|string|max:255',
            'destino' => 'required|string|max:255',
            'capacidad' => 'required|integer|min:1',
            'precio' => 'required|numeric|min:0',
            'fecha_salida' => 'required|date',
        ]);

        Transporte::create($request->all());
        return redirect()->route('admin.transportes.index')->with('success', 'Transporte registrado correctamente.');
    }

    public function destroy($id)
{
    // Buscamos el registro y lo eliminamos (Soft Delete)
    $registro = Transporte::findOrFail($id);
    $registro->delete(); 

    return redirect()->back()->with('success', 'Registro eliminado correctamente.');
}

    public function update(Request $request, Transporte $transporte)
{
    $request->validate([
        'tipo' => 'required|string',
        'origen' => 'required|string',
        'destino' => 'required|string',
        'precio' => 'required|numeric',
    ]);

    $transporte->update($request->all());
    return redirect()->route('admin.transportes.index')->with('success', 'Transporte actualizado.');
}
}