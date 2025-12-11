<?php
// routes/web.php

use App\Http\Controllers\EncuestaController;
use App\Http\Controllers\PreguntaController;
use App\Http\Controllers\RespuestaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas públicas para responder encuestas
Route::get('/e/{enlaceCorto}', [EncuestaController::class, 'show'])->name('encuestas.public.show');
Route::post('/e/{enlaceCorto}', [RespuestaController::class, 'store'])->name('encuestas.responder');
Route::get('/gracias', [RespuestaController::class, 'gracias'])->name('encuestas.gracias');

// Rutas protegidas con autenticación
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        return redirect()->route('encuestas.index');
    })->name('dashboard');

    // CRUD de Encuestas
    Route::resource('encuestas', EncuestaController::class)->except(['show']);
    
    // Reporte de encuesta
    Route::get('/encuestas/{encuesta}/reporte', [EncuestaController::class, 'reporte'])
        ->name('encuestas.reporte');

    // CRUD de Preguntas
    Route::post('/encuestas/{encuesta}/preguntas', [PreguntaController::class, 'store'])
        ->name('preguntas.store');
    Route::delete('/encuestas/{encuesta}/preguntas/{pregunta}', [PreguntaController::class, 'destroy'])
        ->name('preguntas.destroy');
});

require __DIR__.'/auth.php';