<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Crea la tabla 'appointments' con las columnas esperadas por los tests (title, start_time, end_time, status).
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            // Clave foránea que referencia al usuario que crea la cita
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Campos de la cita

            // title: Reemplaza 'subject' para coincidir con el test.
            $table->string('title'); 

            // description: Reemplaza 'details' para coincidir con el test.
            $table->text('description')->nullable(); 

            // start_time y end_time: Reemplazan 'date' y 'time' como campos de fecha y hora combinados (timestamp).
            $table->timestamp('start_time'); 
            $table->timestamp('end_time'); 

            // status: Necesario porque el test intentaba insertar esta columna.
            $table->string('status')->default('pending'); 

            $table->timestamps(); // Columnas created_at y updated_at
            
            // Indice combinado para asegurar que las consultas por usuario/fecha/hora sean rápidas
            // Nota: Se ha actualizado el índice para usar las nuevas columnas de timestamp.
            $table->index(['user_id', 'start_time', 'end_time']);
        });
    }

    /**
     * Reverse the migrations.
     * Elimina la tabla 'appointments' si se revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};