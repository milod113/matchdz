<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RefereeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => UserResource::make($this->whenLoaded('user')),
            'numero_licence' => $this->numero_licence,
            'niveau' => $this->niveau,
            'nombre_matchs_arbitres' => $this->nombre_matchs_arbitres,
            'disponible' => $this->disponible,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
