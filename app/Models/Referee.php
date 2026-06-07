<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Referee extends Model
{
    protected $fillable = [
        'user_id',
        'numero_licence',
        'niveau',
        'nombre_matchs_arbitres',
        'disponible',
    ];

    protected function casts(): array
    {
        return [
            'nombre_matchs_arbitres' => 'integer',
            'disponible' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
