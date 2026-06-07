<?php

namespace App\Policies;

use App\Models\Matche;
use App\Models\User;

class MatchPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Matche $match): bool
    {
        return true;
    }

    public function submitScore(User $user, Matche $match): bool
    {
        return $user->isArbitre() && $user->id === $match->arbitre_id;
    }

    public function validateArbitre(User $user, Matche $match): bool
    {
        return $user->isArbitre()
            && $user->id === $match->arbitre_id
            && $match->score_domicile !== null
            && !$match->valide_arbitre;
    }

    public function validateCapitaine(User $user, Matche $match): bool
    {
        if (!$user->isCapitaine()) {
            return false;
        }

        $team = $user->team;

        if (!$team) {
            return false;
        }

        $isDomicile = $match->equipe_domicile_id === $team->id;
        $isExterieur = $match->equipe_exterieur_id === $team->id;

        if (!$isDomicile && !$isExterieur) {
            return false;
        }

        if ($match->score_domicile === null) {
            return false;
        }

        $flag = $isDomicile ? 'valide_capitaine_domicile' : 'valide_capitaine_exterieur';

        return !$match->$flag;
    }

    public function create(User $user): bool
    {
        return $user->isCapitaine() || $user->isAdmin();
    }

    public function update(User $user, Matche $match): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Matche $match): bool
    {
        return $user->isAdmin();
    }
}
