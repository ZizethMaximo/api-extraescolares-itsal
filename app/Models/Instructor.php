<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instructor extends Model
{
    protected $table = 'instructores';

    protected $fillable = [
        'nombre',
        'especialidad',
        'telefono',
    ];

    // Un instructor imparte muchos talleres (1:N)
    public function talleres(): HasMany
    {
        return $this->hasMany(Taller::class, 'instructor_id');
    }
}
