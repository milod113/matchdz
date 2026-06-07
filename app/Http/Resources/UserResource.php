<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'type' => $this->type,
            'phone' => $this->phone,
            'photo' => $this->photo ? asset('storage/' . $this->photo) : null,
            'photo_url' => $this->photo_url,
            'is_verified_player' => (bool) $this->is_verified_player,
            'verification_status' => $this->verification_status,
            'verification_badge' => $this->verification_badge,
            'verified_at' => $this->verified_at?->toISOString(),
            'team' => TeamResource::make($this->whenLoaded('team')),
            'referee_profile' => RefereeResource::make($this->whenLoaded('refereeProfile')),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
