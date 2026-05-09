<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UsuariosImport;
use App\Exports\UsuariosExport;
class ImportController extends Controller
{
    public function index()
    {
        return view('admin.usuarios.import');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        Excel::import(new UsuariosImport, $request->file('file'));

        return redirect()->back()->with('success', 'Usuarios importados correctamente.');
    }

    public function export()
{
    // Descarga el archivo con el nombre 'lista_usuarios.xlsx'
    return Excel::download(new UsuariosExport, 'lista_usuarios.xlsx');
}
}