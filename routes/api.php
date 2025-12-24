<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// IMPORTACIÓN DE CONTROLADORES
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\MedicalRecordController;
use App\Http\Controllers\Api\PrescriptionController; // <-- IMPORTANTE
use App\Http\Controllers\Api\MedicineController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- RUTAS PÚBLICAS (Pruébalas sin Token en Insomnia) ---
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Sacamos recetas y medicamentos temporalmente para que los pruebes
Route::apiResource('recetas', PrescriptionController::class);
Route::apiResource('medicamentos', MedicineController::class);

// --- RUTAS PROTEGIDAS (Requieren Token de Sanctum) ---
Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('medicos', DoctorController::class);
    Route::apiResource('pacientes', PatientController::class);
    Route::apiResource('expedientes', MedicalRecordController::class);
    Route::get('/expedientes/paciente/{patient_id}', [MedicalRecordController::class, 'showByPatient']);
    Route::apiResource('citas', AppointmentController::class);
    
    // Rutas que faltaban por importar correctamente
    Route::apiResource('clinicas', 'App\Http\Controllers\Api\ClinicController');
    Route::apiResource('consultorios', 'App\Http\Controllers\Api\OfficeController');
    Route::apiResource('roles', 'App\Http\Controllers\Api\RoleController');
    Route::apiResource('usuarios', 'App\Http\Controllers\Api\UserController');

    Route::get('/pacientes/{id}/historial', [PatientController::class, 'history']);
});