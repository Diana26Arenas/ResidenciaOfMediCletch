<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'telefono',
        'fecha_nacimiento',
        'genero',
        'direccion',
    ];

    /**
     * Relación: Un paciente tiene muchas citas.
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Relación: Un paciente tiene muchos expedientes médicos.
     */
    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }
}