<?php

namespace App\Http\Controllers\Arbitre;

use App\Http\Controllers\Controller;
use App\Models\Matche;
use App\Models\MatchReport;
use App\Models\Team;
use App\Services\RefereeReportService;
use App\Services\ScoreValidationService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private readonly RefereeReportService $refereeReportService,
        private readonly ScoreValidationService $scoreValidationService
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();

        $upcomingMatches = Matche::with(['equipeDomicile', 'equipeExterieur'])
            ->where('arbitre_id', $user->id)
            ->whereIn('statut', ['pending', 'played'])
            ->orderBy('date_match', 'asc')
            ->limit(5)
            ->get();

        $recentMatches = Matche::with(['equipeDomicile', 'equipeExterieur'])
            ->where('arbitre_id', $user->id)
            ->whereIn('statut', ['validated', 'completed'])
            ->orderBy('date_match', 'desc')
            ->limit(5)
            ->get();

        $stats = [
            'total_arbitres' => Matche::where('arbitre_id', $user->id)->count(),
            'upcoming' => Matche::where('arbitre_id', $user->id)
                ->whereIn('statut', ['pending', 'played'])->count(),
            'pending_reports' => Matche::where('arbitre_id', $user->id)
                ->where('rapport_arbitrage_complet', false)
                ->whereIn('statut', ['played', 'validated'])
                ->count(),
        ];

        return view('arbitre.dashboard', compact('upcomingMatches', 'recentMatches', 'stats'));
    }

    public function matches(Request $request)
    {
        $user = $request->user();

        $query = Matche::with(['equipeDomicile', 'equipeExterieur'])
            ->where('arbitre_id', $user->id);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $matches = $query->orderBy('date_match', 'desc')->paginate(15)->withQueryString();

        return view('arbitre.matches.index', compact('matches'));
    }

    public function showMatch(Matche $match)
    {
        $match->load(['equipeDomicile.capitaine', 'equipeExterieur.capitaine', 'matchReports.team', 'matchReports.referee']);

        $missingReports = $this->refereeReportService->getMissingReports($match);

        return view('arbitre.matches.show', compact('match', 'missingReports'));
    }

    public function submitScoreForm(Matche $match)
    {
        $match->load(['equipeDomicile', 'equipeExterieur']);

        return view('arbitre.matches.submit-score', compact('match'));
    }

    public function submitScore(Request $request, Matche $match)
    {
        $validated = $request->validate([
            'score_domicile' => ['required', 'integer', 'min:0'],
            'score_exterieur' => ['required', 'integer', 'min:0'],
        ]);

        try {
            $this->scoreValidationService->submitScore(
                $match,
                $validated['score_domicile'],
                $validated['score_exterieur'],
                $request->user()
            );
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('arbitre.matches.show', $match)
            ->with('success', 'Score soumis avec succès.');
    }

    public function validateMatch(Request $request, Matche $match)
    {
        try {
            $this->scoreValidationService->validateByArbitre($match, $request->user());
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Match validé avec succès.');
    }

    public function submitReportForm(Matche $match, Team $team)
    {
        $match->load(['equipeDomicile', 'equipeExterieur']);

        if ($match->equipe_domicile_id !== $team->id && $match->equipe_exterieur_id !== $team->id) {
            abort(404, 'Cette équipe ne participe pas à ce match.');
        }

        if ($match->hasReportForTeam($team->id)) {
            return redirect()->route('arbitre.matches.show', $match)
                ->with('error', 'Un rapport a déjà été soumis pour cette équipe.');
        }

        return view('arbitre.matches.submit-report', compact('match', 'team'));
    }

    public function submitReport(Request $request, Matche $match)
    {
        $validated = $request->validate([
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'fair_play' => ['required', 'integer', 'min:1', 'max:5'],
            'respect_horaires' => ['required', 'integer', 'min:1', 'max:5'],
            'langage' => ['required', 'integer', 'min:1', 'max:5'],
            'absence_agressivite' => ['required', 'integer', 'min:1', 'max:5'],
            'commentaire' => ['nullable', 'string', 'max:1000'],
        ]);

        $team = Team::findOrFail($validated['team_id']);

        try {
            $this->refereeReportService->submitReport(
                match: $match,
                team: $team,
                referee: $request->user(),
                fairPlay: $validated['fair_play'],
                respectHoraires: $validated['respect_horaires'],
                langage: $validated['langage'],
                absenceAgressivite: $validated['absence_agressivite'],
                commentaire: $validated['commentaire']
            );
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('arbitre.matches.show', $match)
            ->with('success', 'Rapport soumis avec succès.');
    }

    public function history(Request $request)
    {
        $user = $request->user();

        $matches = Matche::with(['equipeDomicile', 'equipeExterieur', 'matchReports'])
            ->where('arbitre_id', $user->id)
            ->whereIn('statut', ['validated', 'completed'])
            ->orderBy('date_match', 'desc')
            ->paginate(15);

        return view('arbitre.history', compact('matches'));
    }

    public function profile(Request $request)
    {
        $user = $request->user();
        $refereeProfile = $user->refereeProfile;

        $stats = [
            'total_matches' => Matche::where('arbitre_id', $user->id)->count(),
            'completed_matches' => Matche::where('arbitre_id', $user->id)
                ->whereIn('statut', ['validated', 'completed'])->count(),
            'pending_matches' => Matche::where('arbitre_id', $user->id)
                ->whereIn('statut', ['pending', 'played'])->count(),
        ];

        return view('arbitre.profile', compact('refereeProfile', 'stats'));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'photo' => ['sometimes', 'nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            if ($user->photo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->photo);
            }
            $path = $request->file('photo')->store('photos/arbitres', 'public');
            $validated['photo'] = $path;
        }

        $user->update($validated);

        return back()->with('success', 'Profil mis à jour avec succès.');
    }

    public function deletePhoto(Request $request)
    {
        $user = $request->user();

        if ($user->photo) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($user->photo);
            $user->update(['photo' => null]);
        }

        return back()->with('success', 'Photo supprimée avec succès.');
    }
}
