<?php

namespace App\Services;

use App\Models\Matche;
use App\Models\MatchRequest;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MatchManagementService
{
    public function createMatchRequest(
        Team $equipeDemandeuse,
        Team $equipeReceveuse,
        User $creator,
        ?string $dateProposee = null,
        ?string $message = null
    ): MatchRequest {
        if ($equipeDemandeuse->id === $equipeReceveuse->id) {
            throw new \InvalidArgumentException('Une équipe ne peut pas s\'envoyer une demande à elle-même.');
        }

        $existingRequest = MatchRequest::where(function ($q) use ($equipeDemandeuse, $equipeReceveuse) {
            $q->where('equipe_demandeuse_id', $equipeDemandeuse->id)
                ->where('equipe_receveuse_id', $equipeReceveuse->id)
                ->where('statut', 'pending');
        })
            ->orWhere(function ($q) use ($equipeDemandeuse, $equipeReceveuse) {
                $q->where('equipe_demandeuse_id', $equipeReceveuse->id)
                    ->where('equipe_receveuse_id', $equipeDemandeuse->id)
                    ->where('statut', 'pending');
            })
            ->exists();

        if ($existingRequest) {
            throw new \RuntimeException('Une demande de match est déjà en cours entre ces deux équipes.');
        }

        return DB::transaction(function () use ($equipeDemandeuse, $equipeReceveuse, $creator, $dateProposee, $message) {
            $matchRequest = MatchRequest::create([
                'equipe_demandeuse_id' => $equipeDemandeuse->id,
                'equipe_receveuse_id' => $equipeReceveuse->id,
                'statut' => 'pending',
                'date_proposee' => $dateProposee,
                'message' => $message,
                'created_by' => $creator->id,
            ]);

            Log::info("Match request créée: Équipe #{$equipeDemandeuse->id} → Équipe #{$equipeReceveuse->id}");

            return $matchRequest->load(['equipeDemandeuse.capitaine', 'equipeReceveuse.capitaine', 'creator']);
        });
    }

    public function acceptMatchRequest(MatchRequest $matchRequest, User $responder): Matche
    {
        if (!$matchRequest->isPending()) {
            throw new \RuntimeException('Cette demande de match n\'est plus en attente.');
        }

        return DB::transaction(function () use ($matchRequest, $responder) {
            $matchRequest->update([
                'statut' => 'accepted',
                'responded_by' => $responder->id,
                'responded_at' => now(),
            ]);

            $match = Matche::create([
                'equipe_domicile_id' => $matchRequest->equipe_demandeuse_id,
                'equipe_exterieur_id' => $matchRequest->equipe_receveuse_id,
                'arbitre_id' => null,
                'score_domicile' => null,
                'score_exterieur' => null,
                'valide_arbitre' => false,
                'valide_capitaine_domicile' => false,
                'valide_capitaine_exterieur' => false,
                'statut' => 'pending',
                'date_match' => $matchRequest->date_proposee ?? now()->addDays(7),
            ]);

            Log::info("Match request acceptée: Match #{$match->id} créé à partir de la demande #{$matchRequest->id}");

            return $match->load(['equipeDomicile.capitaine', 'equipeExterieur.capitaine', 'arbitre']);
        });
    }

    public function rejectMatchRequest(MatchRequest $matchRequest, User $responder): MatchRequest
    {
        if (!$matchRequest->isPending()) {
            throw new \RuntimeException('Cette demande de match n\'est plus en attente.');
        }

        return DB::transaction(function () use ($matchRequest, $responder) {
            $matchRequest->update([
                'statut' => 'rejected',
                'responded_by' => $responder->id,
                'responded_at' => now(),
            ]);

            Log::info("Match request rejetée: Demande #{$matchRequest->id} par utilisateur #{$responder->id}");

            return $matchRequest->fresh(['equipeDemandeuse.capitaine', 'equipeReceveuse.capitaine', 'responder']);
        });
    }

    public function cancelMatchRequest(MatchRequest $matchRequest, User $canceller): MatchRequest
    {
        if (!$matchRequest->isPending()) {
            throw new \RuntimeException('Cette demande de match n\'est plus en attente.');
        }

        if ($matchRequest->created_by !== $canceller->id) {
            throw new \UnauthorizedException('Seul le créateur peut annuler cette demande.');
        }

        return DB::transaction(function () use ($matchRequest) {
            $matchRequest->update([
                'statut' => 'cancelled',
            ]);

            Log::info("Match request annulée: Demande #{$matchRequest->id}");

            return $matchRequest->fresh(['equipeDemandeuse.capitaine', 'equipeReceveuse.capitaine']);
        });
    }
}
