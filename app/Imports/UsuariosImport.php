<?php

namespace App\Imports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow; // Para usar la primera fila como encabezado
use Illuminate\Support\Facades\Hash;


class UsuariosImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // El archivo debe tener columnas: nombre, correo, telefono
        return new User([
            'name'     => $row['nombre'],
            'email'    => $row['correo'],
            'phone'    => $row['telefono'],
            'password' => Hash::make('password123'), // Contraseña genérica por defecto
            'role'     => 'user',
        ]);
    }
}