<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MatchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'equipe_domicile' => TeamResource::make($this->whenLoaded('equipeDomicile')),
            'equipe_exterieur' => TeamResource::make($this->whenLoaded('equipeExterieur')),
            'arbitre' => UserResource::make($this->whenLoaded('arbitre')),
            'score_domicile' => $this->score_domicile,
            'score_exterieur' => $this->score_exterieur,
            'validation' => [
                'arbitre' => $this->valide_arbitre,
                'capitaine_domicile' => $this->valide_capitaine_domicile,
                'capitaine_exterieur' => $this->valide_capitaine_exterieur,
                'count' => $this->validation_count,
                'is_complete' => $this->isFullyValidated(),
            ],
            'rapport_arbitrage' => [
                'complet' => $this->rapport_arbitrage_complet,
                'reports_count' => $this->whenCounted('matchReports'),
            ],
            'statut' => $this->statut,
            'date_match' => $this->date_match?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
