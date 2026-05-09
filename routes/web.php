<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ViajePublicoController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas PÚBLICAS (Sin iniciar sesión)

Route::get('/catalogo/destinos', [ViajePublicoController::class, 'destinos'])->name('catalogo.destinos');
Route::get('/catalogo/hospedajes', [ViajePublicoController::class, 'hospedajes'])->name('catalogo.hospedajes');
Route::get('/catalogo/transportes', [ViajePublicoController::class, 'transportes'])->name('catalogo.transportes');


Route::get('/catalogo', [ViajePublicoController::class, 'index'])->name('catalogo');


Route::get('/catalogo/{viaje}', [ViajePublicoController::class, 'show'])->name('viajes.show');

// Rutas PROTEGIDAS (Solo para clientes logueados)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Aquí se procesa la compra
    Route::post('/catalogo/{viaje}/comprar', [App\Http\Controllers\ViajePublicoController::class, 'comprar'])->name('viajes.comprar');
    
    Route::get('/mis-viajes', function () {
        $reservaciones = Auth::user()->reservaciones()->with('viaje.destino')->get();
        return view('mis-viajes', compact('reservaciones'));
    })->name('mis-viajes');
    Route::post('/mis-viajes/{reservacion}/cancelar', [App\Http\Controllers\ViajePublicoController::class, 'cancelar'])->name('viajes.cancelar');
    Route::get('/ticket/{reservacion}/download', [App\Http\Controllers\TicketController::class, 'download'])->name('ticket.download');
});

// Rutas estrictamente para ADMINISTRADORES
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Panel principal
    Route::get('/panel', function () { 
        return view('dashboard'); 
    })->name('panel');

    Route::get('/usuarios/export', [App\Http\Controllers\Admin\ImportController::class, 'export'])->name('usuarios.export');
    
    // CRUDs completos para todos los módulos del PDF
    Route::resource('destinos', \App\Http\Controllers\Admin\DestinoController::class);
    Route::resource('hospedajes', \App\Http\Controllers\Admin\HospedajeController::class);
    Route::resource('transportes', \App\Http\Controllers\Admin\TransporteController::class);
    Route::resource('viajes', \App\Http\Controllers\Admin\ViajeController::class);
    Route::get('/usuarios/import', [App\Http\Controllers\Admin\ImportController::class, 'index'])->name('usuarios.import');
    Route::post('/usuarios/import', [App\Http\Controllers\Admin\ImportController::class, 'store'])->name('usuarios.import.store');
    });

// Rutas del perfil (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';