<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Matche extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipe_domicile_id',
        'equipe_exterieur_id',
        'arbitre_id',
        'score_domicile',
        'score_exterieur',
        'valide_arbitre',
        'valide_capitaine_domicile',
        'valide_capitaine_exterieur',
        'rapport_arbitrage_complet',
        'statut',
        'date_match',
    ];

    protected function casts(): array
    {
        return [
            'score_domicile' => 'integer',
            'score_exterieur' => 'integer',
            'valide_arbitre' => 'boolean',
            'valide_capitaine_domicile' => 'boolean',
            'valide_capitaine_exterieur' => 'boolean',
            'rapport_arbitrage_complet' => 'boolean',
            'date_match' => 'datetime',
        ];
    }

    public function equipeDomicile(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'equipe_domicile_id');
    }

    public function equipeExterieur(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'equipe_exterieur_id');
    }

    public function arbitre(): BelongsTo
    {
        return $this->belongsTo(User::class, 'arbitre_id');
    }

    public function matchReports(): HasMany
    {
        return $this->hasMany(MatchReport::class, 'match_id');
    }

    public function isFullyValidated(): bool
    {
        return $this->valide_arbitre
            && $this->valide_capitaine_domicile
            && $this->valide_capitaine_exterieur;
    }

    public function isReportComplete(): bool
    {
        return $this->rapport_arbitrage_complet === true;
    }

    public function canBeCompleted(): bool
    {
        return $this->isFullyValidated() && $this->isReportComplete();
    }

    public function getValidationCountAttribute(): int
    {
        return (int) $this->valide_arbitre
            + (int) $this->valide_capitaine_domicile
            + (int) $this->valide_capitaine_exterieur;
    }

    public function hasReportForTeam(int $teamId): bool
    {
        return $this->matchReports()->where('team_id', $teamId)->exists();
    }

    public function getReportsCountAttribute(): int
    {
        return $this->matchReports()->count();
    }
}
