<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destino;
use Illuminate\Http\Request;

class DestinoController extends Controller
{
    public function index()
    {
        $destinos = Destino::all();
        return view('admin.destinos.index', compact('destinos'));
    }

    public function create()
    {
        return view('admin.destinos.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'pais' => 'required|string|max:255',
        'precio_base' => 'required|numeric|min:0',
        'imagenes.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048' // Valida que sean imágenes de max 2MB
    ]);

    // 1. Creamos el destino
    $destino = Destino::create($request->except('imagenes'));

    // 2. Revisamos si el admin subió imágenes
    if ($request->hasFile('imagenes')) {
        foreach ($request->file('imagenes') as $imagen) {
            // Guarda el archivo en storage/app/public/destinos
            $ruta = $imagen->store('destinos', 'public'); 
            
            // Guarda la ruta en la base de datos
            $destino->imagenes()->create(['ruta_imagen' => $ruta]);
        }
    }

    return redirect()->route('admin.destinos.index')->with('success', 'Destino y galería creados correctamente.');
}

    public function edit(Destino $destino)
    {
        return view('admin.destinos.edit', compact('destino'));
    }

    public function update(Request $request, Destino $destino)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'pais' => 'required|string|max:255',
        'precio_base' => 'required|numeric|min:0',
    ]);

    $destino->update($request->all());
    return redirect()->route('admin.destinos.index')->with('success', 'Destino actualizado correctamente.');
}
    public function destroy($id)
{
    // Buscamos el registro y lo eliminamos (Soft Delete)
    $registro = Destino::findOrFail($id);
    $registro->delete(); 

    return redirect()->back()->with('success', 'Registro eliminado correctamente.');
}
}