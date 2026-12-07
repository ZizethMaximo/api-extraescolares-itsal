<?php

use App\Http\Controllers\Api\AlumnoController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AvisoController;
use App\Http\Controllers\Api\ConstanciaCreditoController;
use App\Http\Controllers\Api\InstructorController;
use App\Http\Controllers\Api\TallerController;
use Illuminate\Support\Facades\Route;

// Ruta pública: es la única puerta abierta sin token porque sirve para iniciar sesión
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas: exigen el encabezado "Authorization: Bearer <token>"
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Instructores
    Route::get('/instructores', [InstructorController::class, 'index']);
    Route::post('/instructores', [InstructorController::class, 'store']);
    Route::match(['put', 'patch'], '/instructores/{instructor}', [InstructorController::class, 'update']);
    Route::delete('/instructores/{instructor}', [InstructorController::class, 'destroy']);

    // Alumnos
    Route::get('/alumnos', [AlumnoController::class, 'index']);
    Route::post('/alumnos', [AlumnoController::class, 'store']);
    Route::match(['put', 'patch'], '/alumnos/{alumno}', [AlumnoController::class, 'update']);
    Route::delete('/alumnos/{alumno}', [AlumnoController::class, 'destroy']);

    // Talleres e Inscripciones
    Route::get('/talleres', [TallerController::class, 'index']);
    Route::post('/talleres', [TallerController::class, 'store']);
    Route::match(['put', 'patch'], '/talleres/{taller}', [TallerController::class, 'update']);
    Route::delete('/talleres/{taller}', [TallerController::class, 'destroy']);
    Route::post('/talleres/{taller}/inscribir', [TallerController::class, 'inscribirAlumno']);
    Route::delete('/talleres/{taller}/alumnos/{alumnoId}', [TallerController::class, 'bajaAlumno']);

    // Constancias de liberación de crédito
    Route::get('/constancias', [ConstanciaCreditoController::class, 'index']);
    Route::post('/constancias', [ConstanciaCreditoController::class, 'store']);
    Route::match(['put', 'patch'], '/constancias/{constancia}', [ConstanciaCreditoController::class, 'update']);
    Route::delete('/constancias/{constancia}', [ConstanciaCreditoController::class, 'destroy']);

    // Avisos del coordinador
    Route::get('/avisos', [AvisoController::class, 'index']);
    Route::post('/avisos', [AvisoController::class, 'store']);
    Route::match(['put', 'patch'], '/avisos/{aviso}', [AvisoController::class, 'update']);
    Route::delete('/avisos/{aviso}', [AvisoController::class, 'destroy']);
});
