<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeamMemberRequest;
use App\Http\Requests\UpdateTeamMemberRequest;
use App\Http\Resources\TeamMemberResource;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class TeamMemberController extends Controller
{
    public function index(Team $team): JsonResponse
    {
        $members = $team->members()->with('user')->orderByDesc('created_at')->get();

        return response()->json([
            'data' => TeamMemberResource::collection($members),
        ]);
    }

    public function store(StoreTeamMemberRequest $request, Team $team): JsonResponse
    {
        $this->authorizeCaptain($request->user(), $team);

        $existingActiveMembership = TeamMember::query()
            ->where('user_id', $request->integer('user_id'))
            ->where('status', 'active')
            ->exists();

        if ($existingActiveMembership) {
            return response()->json(['message' => 'Ce joueur appartient déjà à une équipe active.'], 422);
        }

        $member = $team->members()->updateOrCreate(
            ['user_id' => $request->integer('user_id')],
            [
                'position' => $request->input('position'),
                'jersey_number' => $request->input('jersey_number'),
                'status' => $request->input('status', 'pending'),
                'joined_at' => $request->input('status', 'pending') === 'active' ? now() : null,
            ]
        );

        $member->load('user');

        return response()->json([
            'message' => 'Membre d’équipe ajouté avec succès.',
            'data' => TeamMemberResource::make($member)->resolve(),
        ], 201);
    }

    public function update(UpdateTeamMemberRequest $request, Team $team, TeamMember $member): JsonResponse
    {
        $this->authorizeCaptain($request->user(), $team);
        abort_unless($member->team_id === $team->id, 404);

        $data = $request->validated();
        if (($data['status'] ?? null) === 'active' && !$member->joined_at) {
            $data['joined_at'] = now();
        }

        $member->update($data);
        $member->load('user');

        return response()->json([
            'message' => 'Membre d’équipe mis à jour avec succès.',
            'data' => TeamMemberResource::make($member)->resolve(),
        ]);
    }

    public function destroy(Team $team, TeamMember $member): JsonResponse
    {
        $this->authorizeCaptain(request()->user(), $team);
        abort_unless($member->team_id === $team->id, 404);

        $member->delete();

        return response()->json(['message' => 'Membre retiré de l’équipe avec succès.']);
    }

    private function authorizeCaptain(User $user, Team $team): void
    {
        abort_unless($user->id === $team->capitaine_id || $user->isAdmin(), 403);
    }
}
