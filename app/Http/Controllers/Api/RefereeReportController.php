<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMatchReportRequest;
use App\Http\Resources\MatchReportResource;
use App\Models\Matche;
use App\Models\Team;
use App\Services\RefereeReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RefereeReportController extends Controller
{
    public function __construct(
        private readonly RefereeReportService $refereeReportService
    ) {}

    public function store(StoreMatchReportRequest $request, Matche $match): JsonResponse
    {
        $referee = $request->user();
        $team = Team::findOrFail($request->team_id);

        if (!$this->refereeReportService->canSubmitReport($match, $team, $referee)) {
            return $this->getUnauthorizedResponse($match, $team, $referee);
        }

        try {
            $report = $this->refereeReportService->submitReport(
                match: $match,
                team: $team,
                referee: $referee,
                fairPlay: $request->fair_play,
                respectHoraires: $request->respect_horaires,
                langage: $request->langage,
                absenceAgressivite: $request->absence_agressivite,
                commentaire: $request->commentaire
            );
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $match->refresh()->load(['matchReports', 'equipeDomicile', 'equipeExterieur']);
        $team->refresh();

        $missingReports = $this->refereeReportService->getMissingReports($match);

        return response()->json([
            'message' => 'Rapport d\'arbitrage soumis avec succès.',
            'data' => [
                'report' => MatchReportResource::make($report)->resolve(),
                'match' => [
                    'id' => $match->id,
                    'statut' => $match->statut,
                    'rapport_arbitrage_complet' => $match->rapport_arbitrage_complet,
                    'reports_count' => $match->matchReports->count(),
                    'missing_reports' => $missingReports,
                ],
                'team_reputation' => [
                    'id' => $team->id,
                    'nom_equipe' => $team->nom_equipe,
                    'reputation_score' => $team->reputation_score,
                    'reputation_count' => $team->reputation_count,
                    'reputation_level' => $team->reputation_level,
                ],
            ],
        ], 201);
    }

    public function show(Matche $match, Team $team): JsonResponse
    {
        $report = $match->matchReports()->where('team_id', $team->id)->first();

        if (!$report) {
            return response()->json(['message' => 'Aucun rapport trouvé pour cette équipe.'], 404);
        }

        $report->load(['team', 'referee']);

        return response()->json([
            'data' => MatchReportResource::make($report)->resolve(),
        ]);
    }

    public function index(Matche $match): JsonResponse
    {
        $reports = $match->matchReports()->with(['team', 'referee'])->get();

        return response()->json([
            'data' => MatchReportResource::collection($reports),
            'meta' => [
                'total' => $reports->count(),
                'complete' => $match->rapport_arbitrage_complet,
                'missing_reports' => $this->refereeReportService->getMissingReports($match),
            ],
        ]);
    }

    public function status(Matche $match): JsonResponse
    {
        $missingReports = $this->refereeReportService->getMissingReports($match);

        return response()->json([
            'data' => [
                'match_id' => $match->id,
                'statut' => $match->statut,
                'rapport_arbitrage_complet' => $match->rapport_arbitrage_complet,
                'reports_submitted' => $match->matchReports()->count(),
                'reports_required' => 2,
                'missing_reports' => $missingReports,
                'score_validated' => $match->isFullyValidated(),
                'can_be_completed' => $match->canBeCompleted(),
            ],
        ]);
    }

    private function getUnauthorizedResponse(Matche $match, Team $team, $referee): JsonResponse
    {
        if (!$referee->isArbitre()) {
            return response()->json(['message' => 'Seul un arbitre peut soumettre un rapport.'], 403);
        }

        if ($match->arbitre_id !== $referee->id) {
            return response()->json(['message' => 'Vous n\'êtes pas l\'arbitre désigné pour ce match.'], 403);
        }

        if ($match->statut === 'cancelled') {
            return response()->json(['message' => 'Ce match a été annulé.'], 422);
        }

        if ($match->equipe_domicile_id !== $team->id && $match->equipe_exterieur_id !== $team->id) {
            return response()->json(['message' => 'Cette équipe ne participe pas à ce match.'], 422);
        }

        if ($match->hasReportForTeam($team->id)) {
            return response()->json(['message' => 'Un rapport a déjà été soumis pour cette équipe.'], 409);
        }

        return response()->json(['message' => 'Action non autorisée.'], 403);
    }
}
