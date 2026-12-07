<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Alumno extends Model
{
    protected $table = 'alumnos';

    protected $fillable = [
        'numero_control',
        'nombre',
        'carrera',
        'semestre',
    ];

    // Un alumno tiene una única constancia de liberación de crédito (1:1)
    public function constanciaCredito(): HasOne
    {
        return $this->hasOne(ConstanciaCredito::class, 'alumno_id');
    }

    // Un alumno puede inscribirse a muchos talleres (N:M)
    public function talleres(): BelongsToMany
    {
        return $this->belongsToMany(Taller::class, 'alumno_taller', 'alumno_id', 'taller_id')
            ->withPivot('periodo')
            ->withTimestamps();
    }
}
