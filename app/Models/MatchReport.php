<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchReport extends Model
{
    protected $fillable = [
        'match_id',
        'team_id',
        'referee_id',
        'fair_play',
        'respect_horaires',
        'langage',
        'absence_agressivite',
        'note_moyenne',
        'commentaire',
    ];

    protected function casts(): array
    {
        return [
            'fair_play' => 'integer',
            'respect_horaires' => 'integer',
            'langage' => 'integer',
            'absence_agressivite' => 'integer',
            'note_moyenne' => 'decimal:2',
        ];
    }

    public function match(): BelongsTo
    {
        return $this->belongsTo(Matche::class, 'match_id');
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function referee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referee_id');
    }

    public static function calculateAverage(int $fairPlay, int $respectHoraires, int $langage, int $absenceAgressivite): float
    {
        return round(($fairPlay + $respectHoraires + $langage + $absenceAgressivite) / 4, 2);
    }

    public function getRatingLevelAttribute(): string
    {
        return match (true) {
            $this->note_moyenne >= 4.5 => 'Excellent',
            $this->note_moyenne >= 3.5 => 'Bon',
            $this->note_moyenne >= 2.5 => 'Moyen',
            $this->note_moyenne >= 1.5 => 'Insuffisant',
            default => 'Très insuffisant',
        };
    }
}
