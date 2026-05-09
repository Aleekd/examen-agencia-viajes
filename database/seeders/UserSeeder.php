<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear el usuario Administrador
        User::create([
            'name' => 'Admin Principal',
            'email' => 'admin@agencia.com',
            'password' => Hash::make('password123'), // Contraseña de prueba
            'role' => 'admin',
            'phone' => '4441234567'
        ]);

        // 2. Crear un usuario Cliente de prueba
        User::create([
            'name' => 'Cliente de Prueba',
            'email' => 'cliente@agencia.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'phone' => '4449876543'
        ]);
    }
}
