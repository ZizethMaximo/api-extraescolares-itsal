<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aviso extends Model
{
    protected $table = 'avisos';

    protected $fillable = [
        'titulo',
        'mensaje',
        'importante',
        'user_id',
    ];

    protected $casts = [
        'importante' => 'boolean',
    ];

    // Cada aviso es publicado por un coordinador autenticado (1:N inverso)
    public function coordinador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
