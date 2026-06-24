<?php

use App\Http\Controllers\MedicoController;
use Illuminate\Support\Facades\Route;

// RUTA PARA LA RAÍZ (CRUD de Servicios)
// Ahora cuando entres a http://127.0.0.1:8000/ ya no saldrá 404
Route::get('/', [MedicoController::class, 'index'])->name('servicios.index');

// RUTAS PARA SERVICIOS
Route::post('/servicio', [MedicoController::class, 'storeServicio'])->name('servicio.store');
Route::delete('/servicio/{id}', [MedicoController::class, 'destroyServicio'])->name('servicio.destroy');

// RUTAS PARA AUTORIZACIONES (Las que ya tenías)
Route::get('/autorizaciones', [MedicoController::class, 'autorizaciones'])->name('autorizaciones');
Route::post('/autorizaciones', [MedicoController::class, 'solicitar'])->name('autorizacion.solicitar');
Route::patch('/autorizaciones/{id}/aprobar', [MedicoController::class, 'aprobar'])->name('autorizacion.aprobar');
Route::delete('/autorizaciones/{id}', [MedicoController::class, 'eliminarAutorizacion'])->name('autorizacion.eliminar');