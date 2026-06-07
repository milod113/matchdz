<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchRequest extends Model
{
    protected $fillable = [
        'equipe_demandeuse_id',
        'equipe_receveuse_id',
        'statut',
        'date_proposee',
        'message',
        'created_by',
        'responded_by',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'date_proposee' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    public function equipeDemandeuse(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'equipe_demandeuse_id');
    }

    public function equipeReceveuse(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'equipe_receveuse_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }

    public function isPending(): bool
    {
        return $this->statut === 'pending';
    }

    public function isAccepted(): bool
    {
        return $this->statut === 'accepted';
    }

    public function isRejected(): bool
    {
        return $this->statut === 'rejected';
    }
}
