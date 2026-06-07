<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Matche;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index(Request $request)
    {
        $query = Matche::with(['equipeDomicile', 'equipeExterieur', 'arbitre']);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('equipeDomicile', fn($sub) => $sub->where('nom_equipe', 'like', "%{$search}%"))
                    ->orWhereHas('equipeExterieur', fn($sub) => $sub->where('nom_equipe', 'like', "%{$search}%"));
            });
        }

        $matches = $query->orderBy('date_match', 'desc')->paginate(15)->withQueryString();

        return view('admin.matches.index', compact('matches'));
    }

    public function show(Matche $match)
    {
        $match->load(['equipeDomicile.capitaine', 'equipeExterieur.capitaine', 'arbitre']);

        return view('admin.matches.show', compact('match'));
    }

    public function edit(Matche $match)
    {
        $teams = Team::orderBy('nom_equipe')->get();
        $arbitres = User::where('type', 'arbitre')->orderBy('name')->get();

        return view('admin.matches.edit', compact('match', 'teams', 'arbitres'));
    }

    public function update(Request $request, Matche $match)
    {
        $validated = $request->validate([
            'equipe_domicile_id' => ['required', 'exists:teams,id'],
            'equipe_exterieur_id' => ['required', 'exists:teams,id', 'different:equipe_domicile_id'],
            'arbitre_id' => ['nullable', 'exists:users,id'],
            'date_match' => ['required', 'date'],
            'statut' => ['required', 'in:pending,played,validated,completed,disputed'],
        ]);

        $match->update($validated);

        return redirect()->route('admin.matches.show', $match)
            ->with('success', 'Le match a été mis à jour avec succès.');
    }

    public function destroy(Matche $match)
    {
        $match->delete();

        return redirect()->route('admin.matches.index')
            ->with('success', 'Le match a été supprimé avec succès.');
    }
}
