<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Appointment extends Model
{
    use HasFactory;

    /**
     * Los atributos que son asignables masivamente (Mass assignable attributes).
     * He actualizado estos campos para coincidir con la estructura de datos que se
     * espera en tus tests (usando title, description, start_time, y end_time).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',       // Foreign key for the user
        'title',         // Title/Subject of the appointment
        'description',   // Details of the appointment
        'start_time',    // Start datetime of the appointment (DB: datetime)
        'end_time',      // End datetime of the appointment (DB: datetime)
        'status',        // Status of the appointment (e.g., pending, confirmed)
    ];

    /**
     * Los atributos que deben ser convertidos a tipos nativos.
     * Es buena práctica castear las columnas de tiempo como 'datetime'
     * para que Laravel las maneje como objetos Carbon.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    /**
     * Define la relación: Una cita pertenece a un usuario (Relación BelongsTo).
     */
    public function user()
    {
        // Assumes the User model is in App\Models\User
        return $this->belongsTo(User::class);
    }
}