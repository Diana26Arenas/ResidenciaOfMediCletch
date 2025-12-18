<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 1. IMPORTAR la clase con el namespace correcto (¡esto es crucial!)
use App\Http\Controllers\Api\AuthController; 
// Si estabas usando el estilo antiguo, esto debe estar ahí:
// use App\Http\Controllers\AuthController; // <-- ESTA LÍNEA DEBE SER ELIMINADA O CORREGIDA

// Ejemplo de Rutas de Autenticación en routes/api.php





/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Rutas de autenticación (Login y Register)
// Asegúrate de que usas AuthController::class, que ahora apunta al import correcto arriba.

// Rutas de Acceso (públicas)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas (requieren token de Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    // Otras rutas protegidas de la API...
});


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


// Rutas protegidas por Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Aquí puedes agregar tus otras rutas protegidas (ej: user data)
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});