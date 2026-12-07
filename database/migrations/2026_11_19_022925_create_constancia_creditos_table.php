<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('constancias_creditos', function (Blueprint $table) {
            $table->id();
            $table->string('folio', 30)->unique();
            $table->date('fecha_emision');
            $table->enum('desempeno', ['Excelente', 'Notable', 'Bueno', 'Suficiente']);
            $table->foreignId('alumno_id')->unique()->constrained('alumnos')->cascadeOnDelete();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('constancia_creditos');
    }
};
