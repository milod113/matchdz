<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TeamResource;
use App\Models\Team;
use App\Services\TeamMatchingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeamSearchController extends Controller
{
    public function __construct(
        private readonly TeamMatchingService $matchingService
    ) {}

    public function search(Request $request): JsonResponse
    {
        $filters = $request->only([
            'ville',
            'villes',
            'min_victoires',
            'max_victoires',
            'min_win_rate',
            'max_win_rate',
            'min_matches',
            'search',
            'sort_by',
            'sort_dir',
        ]);

        if ($request->user()?->team) {
            $teams = $this->matchingService->searchTeams(
                $request->user()->team,
                $filters,
                $request->get('per_page', 15)
            );

            return response()->json(TeamResource::collection($teams)->response()->getData(true));
        }

        $sortBy = $request->get('sort_by', 'nombre_victoires');
        $sortDir = $request->get('sort_dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $allowedSorts = [
            'nom_equipe',
            'ville',
            'nombre_victoires',
            'nombre_defaites',
            'win_rate',
            'reputation_score',
        ];

        if (!in_array($sortBy, $allowedSorts, true)) {
            $sortBy = 'nombre_victoires';
        }

        $teams = Team::query()
            ->with('capitaine')
            ->when($request->filled('ville'), fn($query) => $query->where('ville', $request->ville))
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('nom_equipe', 'like', '%' . $request->search . '%');
            })
            ->when($request->filled('min_victoires'), fn($query) => $query->where('nombre_victoires', '>=', (int) $request->min_victoires))
            ->when($request->filled('max_victoires'), fn($query) => $query->where('nombre_victoires', '<=', (int) $request->max_victoires))
            ->when($request->filled('min_win_rate'), function ($query) use ($request) {
                $query->whereRaw(
                    '(CASE WHEN (nombre_victoires + nombre_defaites) > 0 THEN (nombre_victoires * 100.0 / (nombre_victoires + nombre_defaites)) ELSE 0 END) >= ?',
                    [(float) $request->min_win_rate]
                );
            })
            ->when($request->filled('max_win_rate'), function ($query) use ($request) {
                $query->whereRaw(
                    '(CASE WHEN (nombre_victoires + nombre_defaites) > 0 THEN (nombre_victoires * 100.0 / (nombre_victoires + nombre_defaites)) ELSE 0 END) <= ?',
                    [(float) $request->max_win_rate]
                );
            })
            ->when($request->filled('min_matches'), function ($query) use ($request) {
                $query->whereRaw('(nombre_victoires + nombre_defaites) >= ?', [(int) $request->min_matches]);
            });

        match ($sortBy) {
            'win_rate' => $teams->orderByRaw(
                '(CASE WHEN (nombre_victoires + nombre_defaites) > 0 THEN (nombre_victoires * 100.0 / (nombre_victoires + nombre_defaites)) ELSE 0 END) ' . $sortDir
            ),
            'nom_equipe' => $teams->orderBy('nom_equipe', $sortDir),
            'ville' => $teams->orderBy('ville', $sortDir),
            'nombre_defaites' => $teams->orderBy('nombre_defaites', $sortDir),
            'reputation_score' => $teams->orderBy('reputation_score', $sortDir),
            default => $teams->orderBy('nombre_victoires', $sortDir),
        };

        $teams = $teams->paginate($request->get('per_page', 15));

        return response()->json(TeamResource::collection($teams)->response()->getData(true));
    }

    public function availableTeams(Request $request): JsonResponse
    {
        $teams = Team::query()
            ->when($request->user()?->team, fn($query) => $query->where('id', '!=', $request->user()->team->id))
            ->with('capitaine')
            ->orderBy('nombre_victoires', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json(TeamResource::collection($teams)->response()->getData(true));
    }

    public function villes(Request $request): JsonResponse
    {
        $villes = Team::query()
            ->select('ville')
            ->distinct()
            ->orderBy('ville')
            ->pluck('ville');

        return response()->json(['data' => $villes]);
    }
}
