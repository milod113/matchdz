<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MatchRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'equipe_demandeuse' => TeamResource::make($this->whenLoaded('equipeDemandeuse')),
            'equipe_receveuse' => TeamResource::make($this->whenLoaded('equipeReceveuse')),
            'statut' => $this->statut,
            'date_proposee' => $this->date_proposee?->toISOString(),
            'message' => $this->message,
            'creator' => UserResource::make($this->whenLoaded('creator')),
            'responder' => UserResource::make($this->whenLoaded('responder')),
            'responded_at' => $this->responded_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
