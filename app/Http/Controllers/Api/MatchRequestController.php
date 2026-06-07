<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMatchRequestRequest;
use App\Http\Resources\MatchRequestResource;
use App\Models\MatchRequest;
use App\Services\MatchManagementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MatchRequestController extends Controller
{
    public function __construct(
        private readonly MatchManagementService $matchManagementService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $team = $user->team;

        if (!$team) {
            return response()->json(['message' => 'Vous n\'êtes capitaine d\'aucune équipe.'], 403);
        }

        $query = MatchRequest::with(['equipeDemandeuse.capitaine', 'equipeReceveuse.capitaine', 'creator', 'responder']);

        $type = $request->get('type', 'all');

        if ($type === 'sent') {
            $query->where('equipe_demandeuse_id', $team->id);
        } elseif ($type === 'received') {
            $query->where('equipe_receveuse_id', $team->id);
        } else {
            $query->where(function ($q) use ($team) {
                $q->where('equipe_demandeuse_id', $team->id)
                    ->orWhere('equipe_receveuse_id', $team->id);
            });
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $matchRequests = $query->orderBy('created_at', 'desc')->paginate(15);

        return response()->json(MatchRequestResource::collection($matchRequests)->response()->getData(true));
    }

    public function store(StoreMatchRequestRequest $request): JsonResponse
    {
        $user = $request->user();
        $equipeDemandeuse = $user->team;

        if (!$equipeDemandeuse) {
            return response()->json(['message' => 'Vous n\'êtes capitaine d\'aucune équipe.'], 403);
        }

        $equipeReceveuse = \App\Models\Team::findOrFail($request->equipe_receveuse_id);

        try {
            $matchRequest = $this->matchManagementService->createMatchRequest(
                $equipeDemandeuse,
                $equipeReceveuse,
                $user,
                $request->date_proposee,
                $request->message
            );
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }

        return response()->json([
            'message' => 'Demande de match envoyée avec succès.',
            'data' => MatchRequestResource::make($matchRequest)->resolve(),
        ], 201);
    }

    public function show(MatchRequest $matchRequest): JsonResponse
    {
        $this->authorize('view', $matchRequest);

        $matchRequest->load(['equipeDemandeuse.capitaine', 'equipeReceveuse.capitaine', 'creator', 'responder']);

        return response()->json(MatchRequestResource::make($matchRequest)->resolve());
    }

    public function accept(Request $request, MatchRequest $matchRequest): JsonResponse
    {
        $this->authorize('respond', $matchRequest);

        try {
            $match = $this->matchManagementService->acceptMatchRequest($matchRequest, $request->user());
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => 'Demande de match acceptée. Le match a été créé.',
            'data' => [
                'match_request' => MatchRequestResource::make($matchRequest->fresh(['equipeDemandeuse.capitaine', 'equipeReceveuse.capitaine', 'creator', 'responder']))->resolve(),
                'match' => \App\Http\Resources\MatchResource::make($match)->resolve(),
            ],
        ]);
    }

    public function reject(Request $request, MatchRequest $matchRequest): JsonResponse
    {
        $this->authorize('respond', $matchRequest);

        try {
            $matchRequest = $this->matchManagementService->rejectMatchRequest($matchRequest, $request->user());
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => 'Demande de match rejetée.',
            'data' => MatchRequestResource::make($matchRequest)->resolve(),
        ]);
    }

    public function cancel(Request $request, MatchRequest $matchRequest): JsonResponse
    {
        $this->authorize('cancel', $matchRequest);

        try {
            $matchRequest = $this->matchManagementService->cancelMatchRequest($matchRequest, $request->user());
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\UnauthorizedException $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }

        return response()->json([
            'message' => 'Demande de match annulée.',
            'data' => MatchRequestResource::make($matchRequest)->resolve(),
        ]);
    }
}
