<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Taller extends Model
{
    protected $table = 'talleres';

    protected $fillable = [
        'nombre',
        'categoria',
        'horario',
        'cupo_maximo',
        'instructor_id',
    ];

    // Cada taller pertenece a un instructor (1:N inverso)
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class, 'instructor_id');
    }

    // Un taller tiene muchos alumnos inscritos (N:M)
    public function alumnos(): BelongsToMany
    {
        return $this->belongsToMany(Alumno::class, 'alumno_taller', 'taller_id', 'alumno_id')
            ->withPivot('periodo')
            ->withTimestamps();
    }
}
