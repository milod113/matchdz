<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitScoreRequest;
use App\Http\Resources\MatchResource;
use App\Models\Matche;
use App\Services\ScoreValidationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScoreValidationController extends Controller
{
    public function __construct(
        private readonly ScoreValidationService $validationService
    ) {}

    public function submitScore(SubmitScoreRequest $request, Matche $match): JsonResponse
    {
        $this->authorize('submitScore', $match);

        try {
            $match = $this->validationService->submitScore(
                $match,
                $request->score_domicile,
                $request->score_exterieur,
                $request->user()
            );
        } catch (\UnauthorizedException $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $match->load(['equipeDomicile.capitaine', 'equipeExterieur.capitaine', 'arbitre']);

        return response()->json([
            'message' => 'Score soumis avec succès. En attente des validations.',
            'data' => MatchResource::make($match)->resolve(),
        ]);
    }

    public function validateArbitre(Request $request, Matche $match): JsonResponse
    {
        $this->authorize('validateArbitre', $match);

        try {
            $match = $this->validationService->validateByArbitre($match, $request->user());
        } catch (\UnauthorizedException $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $match->load(['equipeDomicile.capitaine', 'equipeExterieur.capitaine', 'arbitre']);

        $message = $match->isFullyValidated()
            ? 'Match définitivement validé ! Les statistiques ont été mises à jour.'
            : 'Validation arbitre enregistrée.';

        return response()->json([
            'message' => $message,
            'data' => MatchResource::make($match)->resolve(),
        ]);
    }

    public function validateCapitaine(Request $request, Matche $match): JsonResponse
    {
        $this->authorize('validateCapitaine', $match);

        try {
            $match = $this->validationService->validateByCapitaine($match, $request->user());
        } catch (\UnauthorizedException $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $match->load(['equipeDomicile.capitaine', 'equipeExterieur.capitaine', 'arbitre']);

        $message = $match->isFullyValidated()
            ? 'Match définitivement validé ! Les statistiques ont été mises à jour.'
            : 'Validation capitaine enregistrée.';

        return response()->json([
            'message' => $message,
            'data' => MatchResource::make($match)->resolve(),
        ]);
    }
}
