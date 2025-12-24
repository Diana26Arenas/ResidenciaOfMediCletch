<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'diagnostico' => 'required|string',
            'tratamiento' => 'required|string',
        ]);

        $record = MedicalRecord::create($request->all());

        return response()->json([
            'message' => 'Expediente actualizado con éxito',
            'data' => $record
        ], 201);
    }

    // Obtener el historial de un paciente específico
    public function showByPatient($patient_id)
    {
        $records = MedicalRecord::where('patient_id', $patient_id)->orderBy('created_at', 'desc')->get();
        return response()->json($records, 200);
    }
}