<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsuariosExport implements FromCollection, WithHeadings, WithMapping
{
    // 1. Obtenemos todos los usuarios
    public function collection()
    {
        return User::all();
    }

    // 2. Definimos los encabezados de las columnas
    public function headings(): array
    {
        return [
            'ID',
            'Nombre',
            'Correo',
            'Teléfono',
            'Rol',
            'Fecha de Registro',
        ];
    }

    // 3. Mapeamos qué dato va en cada columna
    public function map($user): array
    {
        return [
            $user->id,
            $user->name,
            $user->email,
            $user->phone ?? 'N/A', // Si no tiene teléfono, pone N/A
            strtoupper($user->role),
            $user->created_at->format('d/m/Y'),
        ];
    }
}