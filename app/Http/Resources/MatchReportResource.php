<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MatchReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'match_id' => $this->match_id,
            'team' => [
                'id' => $this->team->id,
                'nom_equipe' => $this->team->nom_equipe,
                'ville' => $this->team->ville,
            ],
            'referee' => [
                'id' => $this->referee->id,
                'name' => $this->referee->name,
            ],
            'ratings' => [
                'fair_play' => $this->fair_play,
                'respect_horaires' => $this->respect_horaires,
                'langage' => $this->langage,
                'absence_agressivite' => $this->absence_agressivite,
            ],
            'note_moyenne' => (float) $this->note_moyenne,
            'rating_level' => $this->rating_level,
            'commentaire' => $this->commentaire,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
