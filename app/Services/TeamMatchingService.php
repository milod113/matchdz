<?php

namespace App\Services;

use App\Models\Team;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class TeamMatchingService
{
    public function searchTeams(Team $currentTeam, array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = Team::query()
            ->where('id', '!=', $currentTeam->id)
            ->with('capitaine');

        $this->applyFilters($query, $filters);

        $this->excludeExistingRequests($query, $currentTeam);

        $this->applySorting($query, $filters['sort_by'] ?? 'win_rate', $filters['sort_dir'] ?? 'desc');

        return $query->paginate($perPage);
    }

    public function getSuggestions(Team $currentTeam, int $limit = 10): array
    {
        $candidates = Team::query()
            ->where('id', '!=', $currentTeam->id)
            ->with('capitaine')
            ->get();

        $scoredTeams = $candidates->map(function ($team) use ($currentTeam) {
            return [
                'team' => $team,
                'score' => $this->calculateCompatibilityScore($currentTeam, $team),
                'breakdown' => $this->getScoreBreakdown($currentTeam, $team),
            ];
        });

        $scoredTeams = $scoredTeams->sortByDesc('score')->take($limit)->values();

        return $scoredTeams->toArray();
    }

    public function findSimilarTeams(Team $currentTeam, int $limit = 5): array
    {
        $winRate = $currentTeam->win_rate;
        $totalMatches = $currentTeam->total_matches;

        $query = Team::query()
            ->where('id', '!=', $currentTeam->id)
            ->where('ville', $currentTeam->ville)
            ->with('capitaine')
            ->orderByRaw('ABS(nombre_victoires + nombre_defaites - ?) ASC', [$totalMatches])
            ->orderByRaw('ABS((CASE WHEN (nombre_victoires + nombre_defaites) > 0 THEN (nombre_victoires * 100.0 / (nombre_victoires + nombre_defaites)) ELSE 0 END) - ?) ASC', [$winRate])
            ->limit($limit);

        return $query->get()->toArray();
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['ville'])) {
            $query->where('ville', $filters['ville']);
        }

        if (!empty($filters['villes'])) {
            $query->whereIn('ville', $filters['villes']);
        }

        if (isset($filters['min_victoires'])) {
            $query->where('nombre_victoires', '>=', $filters['min_victoires']);
        }

        if (isset($filters['max_victoires'])) {
            $query->where('nombre_victoires', '<=', $filters['max_victoires']);
        }

        if (isset($filters['min_win_rate'])) {
            $query->whereRaw('(nombre_victoires + nombre_defaites) > 0')
                ->whereRaw('(nombre_victoires * 100.0 / (nombre_victoires + nombre_defaites)) >= ?', [$filters['min_win_rate']]);
        }

        if (isset($filters['max_win_rate'])) {
            $query->whereRaw('(nombre_victoires + nombre_defaites) > 0')
                ->whereRaw('(nombre_victoires * 100.0 / (nombre_victoires + nombre_defaites)) <= ?', [$filters['max_win_rate']]);
        }

        if (isset($filters['min_matches'])) {
            $query->whereRaw('(nombre_victoires + nombre_defaites) >= ?', [$filters['min_matches']]);
        }

        if (!empty($filters['search'])) {
            $query->where('nom_equipe', 'like', "%{$filters['search']}%");
        }
    }

    private function excludeExistingRequests(Builder $query, Team $currentTeam): void
    {
        $pendingRequestTeamIds = \App\Models\MatchRequest::where(function ($q) use ($currentTeam) {
            $q->where('equipe_demandeuse_id', $currentTeam->id)
                ->orWhere('equipe_receveuse_id', $currentTeam->id);
        })
            ->where('statut', 'pending')
            ->get()
            ->flatMap(function ($request) use ($currentTeam) {
                return [$request->equipe_demandeuse_id, $request->equipe_receveuse_id];
            })
            ->filter(fn($id) => $id !== $currentTeam->id)
            ->unique()
            ->values();

        if ($pendingRequestTeamIds->isNotEmpty()) {
            $query->whereNotIn('id', $pendingRequestTeamIds);
        }
    }

    private function applySorting(Builder $query, string $sortBy, string $sortDir): void
    {
        $direction = strtolower($sortDir) === 'asc' ? 'asc' : 'desc';

        match ($sortBy) {
            'win_rate' => $query->orderByRaw('(CASE WHEN (nombre_victoires + nombre_defaites) > 0 THEN (nombre_victoires * 100.0 / (nombre_victoires + nombre_defaites)) ELSE 0 END) ' . $direction),
            'victoires' => $query->orderBy('nombre_victoires', $direction),
            'defaites' => $query->orderBy('nombre_defaites', $direction),
            'total_matches' => $query->orderByRaw('(nombre_victoires + nombre_defaites) ' . $direction),
            'nom' => $query->orderBy('nom_equipe', $direction),
            'ville' => $query->orderBy('ville', $direction),
            default => $query->orderByRaw('(CASE WHEN (nombre_victoires + nombre_defaites) > 0 THEN (nombre_victoires * 100.0 / (nombre_victoires + nombre_defaites)) ELSE 0 END) ' . $direction),
        };
    }

    private function calculateCompatibilityScore(Team $teamA, Team $teamB): float
    {
        $score = 0.0;

        $villeScore = $teamA->ville === $teamB->ville ? 30.0 : 0.0;
        $score += $villeScore;

        $winRateDiff = abs($teamA->win_rate - $teamB->win_rate);
        $winRateScore = max(0, 40 - ($winRateDiff * 0.8));
        $score += $winRateScore;

        $totalMatchesA = $teamA->total_matches;
        $totalMatchesB = $teamB->total_matches;
        $experienceDiff = abs($totalMatchesA - $totalMatchesB);
        $experienceScore = max(0, 30 - ($experienceDiff * 3));
        $score += $experienceScore;

        return round($score, 2);
    }

    private function getScoreBreakdown(Team $teamA, Team $teamB): array
    {
        $villeScore = $teamA->ville === $teamB->ville ? 30.0 : 0.0;

        $winRateDiff = abs($teamA->win_rate - $teamB->win_rate);
        $winRateScore = max(0, 40 - ($winRateDiff * 0.8));

        $totalMatchesA = $teamA->total_matches;
        $totalMatchesB = $teamB->total_matches;
        $experienceDiff = abs($totalMatchesA - $totalMatchesB);
        $experienceScore = max(0, 30 - ($experienceDiff * 3));

        return [
            'ville' => round($villeScore, 2),
            'niveau_similaire' => round($winRateScore, 2),
            'experience_similaire' => round($experienceScore, 2),
        ];
    }
}
