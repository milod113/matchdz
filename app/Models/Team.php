<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_equipe',
        'ville',
        'adresse',
        'logo',
        'nombre_victoires',
        'nombre_defaites',
        'reputation_score',
        'reputation_count',
        'capitaine_id',
    ];

    protected function casts(): array
    {
        return [
            'nombre_victoires' => 'integer',
            'nombre_defaites' => 'integer',
            'reputation_score' => 'decimal:2',
            'reputation_count' => 'integer',
        ];
    }

    public function capitaine(): BelongsTo
    {
        return $this->belongsTo(User::class, 'capitaine_id');
    }

    public function homeMatches(): HasMany
    {
        return $this->hasMany(Matche::class, 'equipe_domicile_id');
    }

    public function awayMatches(): HasMany
    {
        return $this->hasMany(Matche::class, 'equipe_exterieur_id');
    }

    public function sentMatchRequests(): HasMany
    {
        return $this->hasMany(MatchRequest::class, 'equipe_demandeuse_id');
    }

    public function receivedMatchRequests(): HasMany
    {
        return $this->hasMany(MatchRequest::class, 'equipe_receveuse_id');
    }

    public function matchReports(): HasMany
    {
        return $this->hasMany(MatchReport::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(TeamMember::class);
    }

    public function getWinRateAttribute(): float
    {
        $total = $this->nombre_victoires + $this->nombre_defaites;
        return $total > 0 ? round(($this->nombre_victoires / $total) * 100, 2) : 0.0;
    }

    public function getTotalMatchesAttribute(): int
    {
        return $this->nombre_victoires + $this->nombre_defaites;
    }

    public function getReputationLevelAttribute(): string
    {
        return match (true) {
            $this->reputation_score >= 4.5 => 'Excellent',
            $this->reputation_score >= 3.5 => 'Bon',
            $this->reputation_score >= 2.5 => 'Moyen',
            $this->reputation_score >= 1.5 => 'Insuffisant',
            $this->reputation_score > 0 => 'Très insuffisant',
            default => 'Non évalué',
        };
    }

    public function hasReputation(): bool
    {
        return $this->reputation_count > 0;
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }
}
