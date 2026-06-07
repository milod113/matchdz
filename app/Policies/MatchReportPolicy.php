<?php

namespace App\Policies;

use App\Models\MatchReport;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MatchReportPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, MatchReport $matchReport): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isArbitre();
    }

    public function update(User $user, MatchReport $matchReport): bool
    {
        return false;
    }

    public function delete(User $user, MatchReport $matchReport): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, MatchReport $matchReport): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, MatchReport $matchReport): bool
    {
        return $user->isAdmin();
    }
}
