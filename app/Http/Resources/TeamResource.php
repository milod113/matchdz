<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom_equipe' => $this->nom_equipe,
            'ville' => $this->ville,
            'adresse' => $this->adresse,
            'logo' => $this->logo,
            'logo_url' => $this->logo_url,
            'nombre_victoires' => $this->nombre_victoires,
            'nombre_defaites' => $this->nombre_defaites,
            'win_rate' => $this->win_rate,
            'reputation' => [
                'score' => (float) $this->reputation_score,
                'count' => $this->reputation_count,
                'level' => $this->reputation_level,
                'has_rating' => $this->hasReputation(),
            ],
            'capitaine' => UserResource::make($this->whenLoaded('capitaine')),
            'members' => TeamMemberResource::collection($this->whenLoaded('members')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
