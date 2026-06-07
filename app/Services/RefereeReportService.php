<?php

namespace App\Services;

use App\Models\Matche;
use App\Models\MatchReport;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RefereeReportService
{
    public function submitReport(
        Matche $match,
        Team $team,
        User $referee,
        int $fairPlay,
        int $respectHoraires,
        int $langage,
        int $absenceAgressivite,
        ?string $commentaire = null
    ): MatchReport {
        $this->validateSubmission($match, $team, $referee);

        $noteMoyenne = MatchReport::calculateAverage($fairPlay, $respectHoraires, $langage, $absenceAgressivite);

        return DB::transaction(function () use ($match, $team, $referee, $fairPlay, $respectHoraires, $langage, $absenceAgressivite, $noteMoyenne, $commentaire) {
            $report = MatchReport::create([
                'match_id' => $match->id,
                'team_id' => $team->id,
                'referee_id' => $referee->id,
                'fair_play' => $fairPlay,
                'respect_horaires' => $respectHoraires,
                'langage' => $langage,
                'absence_agressivite' => $absenceAgressivite,
                'note_moyenne' => $noteMoyenne,
                'commentaire' => $commentaire,
            ]);

            $this->updateTeamReputation($team);
            $this->updateMatchReportStatus($match);

            return $report->load(['team', 'referee']);
        });
    }

    public function canSubmitReport(Matche $match, Team $team, User $referee): bool
    {
        if (!$referee->isArbitre()) {
            return false;
        }

        if ($match->arbitre_id !== $referee->id) {
            return false;
        }

        if ($match->statut === 'cancelled') {
            return false;
        }

        if ($match->equipe_domicile_id !== $team->id && $match->equipe_exterieur_id !== $team->id) {
            return false;
        }

        if ($match->hasReportForTeam($team->id)) {
            return false;
        }

        return true;
    }

    public function getMissingReports(Matche $match): array
    {
        $reportedTeamIds = $match->matchReports()->pluck('team_id')->toArray();

        $missing = [];

        if (!in_array($match->equipe_domicile_id, $reportedTeamIds)) {
            $missing[] = [
                'team_id' => $match->equipe_domicile_id,
                'team_name' => $match->equipeDomicile->nom_equipe ?? 'Équipe domicile',
                'position' => 'domicile',
            ];
        }

        if (!in_array($match->equipe_exterieur_id, $reportedTeamIds)) {
            $missing[] = [
                'team_id' => $match->equipe_exterieur_id,
                'team_name' => $match->equipeExterieur->nom_equipe ?? 'Équipe extérieur',
                'position' => 'exterieur',
            ];
        }

        return $missing;
    }

    private function validateSubmission(Matche $match, Team $team, User $referee): void
    {
        if (!$referee->isArbitre()) {
            throw new \RuntimeException('Seul un arbitre peut soumettre un rapport d\'arbitrage.');
        }

        if ($match->arbitre_id !== $referee->id) {
            throw new \RuntimeException('Vous n\'êtes pas l\'arbitre désigné pour ce match.');
        }

        if ($match->statut === 'cancelled') {
            throw new \RuntimeException('Ce match a été annulé.');
        }

        if ($match->equipe_domicile_id !== $team->id && $match->equipe_exterieur_id !== $team->id) {
            throw new \RuntimeException('Cette équipe ne participe pas à ce match.');
        }

        if ($match->hasReportForTeam($team->id)) {
            throw new \RuntimeException('Un rapport a déjà été soumis pour cette équipe dans ce match.');
        }
    }

    private function updateTeamReputation(Team $team): void
    {
        $stats = MatchReport::where('team_id', $team->id)
            ->selectRaw('AVG(note_moyenne) as avg_note, COUNT(*) as total')
            ->first();

        $team->update([
            'reputation_score' => round($stats->avg_note ?? 0, 2),
            'reputation_count' => $stats->total ?? 0,
        ]);
    }

    private function updateMatchReportStatus(Matche $match): void
    {
        $match->refresh();
        
        $reportsCount = $match->matchReports()->count();
        $isComplete = $reportsCount >= 2;

        $match->update([
            'rapport_arbitrage_complet' => $isComplete,
        ]);

        $isFullyValidated = $match->isFullyValidated();

        if ($isComplete && $isFullyValidated) {
            $match->update(['statut' => 'completed']);
        } elseif ($isFullyValidated && !$isComplete) {
            $match->update(['statut' => 'validated']);
        }
    }
}
