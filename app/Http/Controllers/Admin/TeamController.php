<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $query = Team::with('capitaine');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom_equipe', 'like', "%{$search}%")
                    ->orWhere('ville', 'like', "%{$search}%");
            });
        }

        if ($request->filled('ville')) {
            $query->where('ville', $request->ville);
        }

        $teams = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        $villes = Team::select('ville')->distinct()->orderBy('ville')->pluck('ville');

        return view('admin.teams.index', compact('teams', 'villes'));
    }

    public function show(Team $team)
    {
        $team->load(['capitaine', 'homeMatches.arbitre', 'awayMatches.arbitre']);

        return view('admin.teams.show', compact('team'));
    }

    public function edit(Team $team)
    {
        return view('admin.teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'nom_equipe' => ['required', 'string', 'max:255'],
            'ville' => ['required', 'string', 'max:255'],
            'adresse' => ['nullable', 'string', 'max:500'],
            'nombre_victoires' => ['required', 'integer', 'min:0'],
            'nombre_defaites' => ['required', 'integer', 'min:0'],
        ]);

        $team->update($validated);

        return redirect()->route('admin.teams.show', $team)
            ->with('success', "L'équipe '{$team->nom_equipe}' a été mise à jour avec succès.");
    }

    public function destroy(Team $team)
    {
        $nomEquipe = $team->nom_equipe;
        $team->delete();

        return redirect()->route('admin.teams.index')
            ->with('success', "L'équipe '{$nomEquipe}' a été supprimée avec succès.");
    }
}
