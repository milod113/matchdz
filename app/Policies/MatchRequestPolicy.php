<?php

namespace App\Policies;

use App\Models\MatchRequest;
use App\Models\User;

class MatchRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isCapitaine() || $user->isAdmin();
    }

    public function view(User $user, MatchRequest $matchRequest): bool
    {
        $team = $user->team;

        if (!$team) {
            return false;
        }

        return $matchRequest->equipe_demandeuse_id === $team->id
            || $matchRequest->equipe_receveuse_id === $team->id
            || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isCapitaine() && $user->team !== null;
    }

    public function respond(User $user, MatchRequest $matchRequest): bool
    {
        if (!$user->isCapitaine()) {
            return false;
        }

        $team = $user->team;

        if (!$team) {
            return false;
        }

        return $matchRequest->equipe_receveuse_id === $team->id && $matchRequest->isPending();
    }

    public function cancel(User $user, MatchRequest $matchRequest): bool
    {
        if (!$user->isCapitaine()) {
            return false;
        }

        return $matchRequest->created_by === $user->id && $matchRequest->isPending();
    }

    public function delete(User $user, MatchRequest $matchRequest): bool
    {
        return $user->isAdmin();
    }
}
