<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        return response()->json(Patient::all(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'   => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email'    => 'required|email|unique:patients,email',
        ]);

        $patient = Patient::create($request->all());
        return response()->json(['message' => 'Paciente creado', 'data' => $patient], 201);
    }

    public function show($id)
    {
        $patient = Patient::find($id);
        if (!$patient) return response()->json(['message' => 'No encontrado'], 404);
        return response()->json($patient, 200);
    }

    // --- NUEVA FUNCIÓN: Ver paciente con TODO su historial ---
    public function history($id)
    {
        // Esto trae al paciente + sus citas + sus expedientes en un solo JSON
        $patient = Patient::with(['appointments.doctor', 'medicalRecords'])->find($id);
        
        if (!$patient) return response()->json(['message' => 'Paciente no encontrado'], 404);
        
        return response()->json($patient, 200);
    }

    public function update(Request $request, $id)
    {
        $patient = Patient::find($id);
        if (!$patient) return response()->json(['message' => 'No encontrado'], 404);

        $request->validate([
            'email' => 'email|unique:patients,email,' . $id,
        ]);

        $patient->update($request->all());
        return response()->json(['message' => 'Paciente actualizado', 'data' => $patient], 200);
    }

    public function destroy($id)
    {
        $patient = Patient::find($id);
        if (!$patient) return response()->json(['message' => 'No encontrado'], 404);

        $patient->delete(); // Aquí ya no hay código extra estorbando
        return response()->json(['message' => 'Paciente eliminado'], 200);
    }
}