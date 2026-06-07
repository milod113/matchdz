<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TeamResource;
use App\Services\TeamMatchingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MatchingController extends Controller
{
    public function __construct(
        private readonly TeamMatchingService $matchingService
    ) {}

    public function suggestions(Request $request): JsonResponse
    {
        $user = $request->user();
        $team = $user->team;

        if (!$team) {
            return response()->json(['message' => 'Vous n\'êtes capitaine d\'aucune équipe.'], 403);
        }

        $suggestions = $this->matchingService->getSuggestions($team, $request->get('limit', 10));

        $formattedSuggestions = array_map(function ($suggestion) {
            return [
                'team' => TeamResource::make($suggestion['team'])->resolve(),
                'compatibility_score' => $suggestion['score'],
                'score_breakdown' => $suggestion['breakdown'],
            ];
        }, $suggestions);

        return response()->json([
            'data' => $formattedSuggestions,
            'meta' => [
                'total' => count($formattedSuggestions),
                'current_team' => [
                    'id' => $team->id,
                    'nom' => $team->nom_equipe,
                    'ville' => $team->ville,
                    'win_rate' => $team->win_rate,
                ],
            ],
        ]);
    }

    public function similarTeams(Request $request): JsonResponse
    {
        $user = $request->user();
        $team = $user->team;

        if (!$team) {
            return response()->json(['message' => 'Vous n\'êtes capitaine d\'aucune équipe.'], 403);
        }

        $similarTeams = $this->matchingService->findSimilarTeams($team, $request->get('limit', 5));

        return response()->json([
            'data' => $similarTeams,
            'meta' => [
                'total' => count($similarTeams),
                'current_team' => [
                    'id' => $team->id,
                    'nom' => $team->nom_equipe,
                    'ville' => $team->ville,
                    'win_rate' => $team->win_rate,
                    'total_matches' => $team->total_matches,
                ],
            ],
        ]);
    }
}
