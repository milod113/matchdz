<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Matche;
use App\Models\MatchReport;
use App\Models\MatchRequest;
use App\Models\Referee;
use App\Models\Team;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_teams' => Team::count(),
            'total_matches' => Matche::count(),
            'active_matches' => Matche::whereIn('statut', ['pending', 'played'])->count(),
            'validated_matches' => Matche::where('statut', 'validated')->count(),
            'disputed_matches' => Matche::where('statut', 'disputed')->count(),
            'total_referees' => Referee::count(),
            'total_users' => User::count(),
            'pending_requests' => MatchRequest::where('statut', 'pending')->count(),
            'total_reports' => MatchReport::count(),
            'avg_reputation' => round(Team::avg('reputation_score'), 2),
        ];

        $recentMatches = Matche::with(['equipeDomicile', 'equipeExterieur', 'arbitre'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recentTeams = Team::with('capitaine')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $disputedMatches = Matche::with(['equipeDomicile', 'equipeExterieur', 'arbitre'])
            ->where('statut', 'disputed')
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        $recentReports = MatchReport::with(['team', 'match.equipeDomicile', 'match.equipeExterieur', 'referee'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentMatches',
            'recentTeams',
            'disputedMatches',
            'recentReports'
        ));
    }
}
