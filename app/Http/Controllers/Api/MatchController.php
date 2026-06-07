<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMatchRequest;
use App\Http\Resources\MatchResource;
use App\Models\Matche;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $matches = Matche::with(['equipeDomicile.capitaine', 'equipeExterieur.capitaine', 'arbitre'])
            ->when($request->statut, fn($q, $statut) => $q->where('statut', $statut))
            ->when($request->team_id, function ($q, $teamId) {
                $q->where(function ($sub) use ($teamId) {
                    $sub->where('equipe_domicile_id', $teamId)
                        ->orWhere('equipe_exterieur_id', $teamId);
                });
            })
            ->orderBy('date_match', 'desc')
            ->paginate(15);

        return response()->json(MatchResource::collection($matches)->response()->getData(true));
    }

    public function store(StoreMatchRequest $request): JsonResponse
    {
        $this->authorize('create', Matche::class);

        $match = Matche::create($request->validated());
        $match->load(['equipeDomicile.capitaine', 'equipeExterieur.capitaine', 'arbitre']);

        return response()->json(MatchResource::make($match)->resolve(), 201);
    }

    public function show(Matche $match): JsonResponse
    {
        $match->load(['equipeDomicile.capitaine', 'equipeExterieur.capitaine', 'arbitre']);

        return response()->json(MatchResource::make($match)->resolve());
    }

    public function update(Request $request, Matche $match): JsonResponse
    {
        $this->authorize('update', $match);

        $validated = $request->validate([
            'arbitre_id' => ['sometimes', 'integer', 'exists:users,id'],
            'date_match' => ['sometimes', 'date'],
            'statut' => ['sometimes', 'in:pending,played,disputed'],
        ]);

        $match->update($validated);
        $match->load(['equipeDomicile.capitaine', 'equipeExterieur.capitaine', 'arbitre']);

        return response()->json(MatchResource::make($match)->resolve());
    }

    public function destroy(Matche $match): JsonResponse
    {
        $this->authorize('delete', $match);

        $match->delete();

        return response()->json(['message' => 'Match supprimé avec succès.']);
    }
}
