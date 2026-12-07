<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConstanciaCredito extends Model
{
    protected $table = 'constancias_creditos';

    protected $fillable = [
        'folio',
        'fecha_emision',
        'desempeno',
        'alumno_id',
    ];

    // Esta constancia pertenece a un único alumno (1:1 inverso)
    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }
}
