<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeamRequest;
use App\Http\Requests\UpdateTeamRequest;
use App\Http\Resources\TeamResource;
use App\Models\Team;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $teams = Team::with(['capitaine', 'members.user'])
            ->when($request->ville, fn($query, $ville) => $query->where('ville', $ville))
            ->orderBy('nombre_victoires', 'desc')
            ->paginate(15);

        return response()->json(TeamResource::collection($teams)->response()->getData(true));
    }

    public function store(StoreTeamRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logos/teams', 'public');
        }

        $team = Team::create([
            ...$validated,
            'capitaine_id' => $request->user()->id,
        ]);

        $team->load(['capitaine', 'members.user']);

        return response()->json(TeamResource::make($team)->resolve(), 201);
    }

    public function show(Team $team): JsonResponse
    {
        $team->load(['capitaine', 'homeMatches', 'awayMatches', 'members.user']);

        return response()->json(TeamResource::make($team)->resolve());
    }

    public function update(UpdateTeamRequest $request, Team $team): JsonResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('logo')) {
            if ($team->logo) {
                Storage::disk('public')->delete($team->logo);
            }

            $validated['logo'] = $request->file('logo')->store('logos/teams', 'public');
        }

        $team->update($validated);
        $team->load(['capitaine', 'members.user']);

        return response()->json(TeamResource::make($team)->resolve());
    }

    public function destroy(Team $team): JsonResponse
    {
        if ($team->logo) {
            Storage::disk('public')->delete($team->logo);
        }

        $team->delete();

        return response()->json(['message' => 'Équipe supprimée avec succès.']);
    }
}
