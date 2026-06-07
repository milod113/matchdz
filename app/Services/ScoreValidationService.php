<?php

namespace App\Services;

use App\Models\Matche;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ScoreValidationService
{
    public function submitScore(Matche $match, int $scoreDomicile, int $scoreExterieur, User $user): Matche
    {
        if ($user->id !== $match->arbitre_id) {
            throw new \UnauthorizedException('Seul l\'arbitre assigné peut saisir le score.');
        }

        if ($match->statut === 'validated' || $match->statut === 'completed') {
            throw new \RuntimeException('Ce match est déjà validé définitivement.');
        }

        return DB::transaction(function () use ($match, $scoreDomicile, $scoreExterieur) {
            $match->update([
                'score_domicile' => $scoreDomicile,
                'score_exterieur' => $scoreExterieur,
                'statut' => 'played',
                'valide_arbitre' => false,
                'valide_capitaine_domicile' => false,
                'valide_capitaine_exterieur' => false,
            ]);

            Log::info("Score soumis pour le match #{$match->id} par l'arbitre #{$match->arbitre_id}");

            return $match->fresh();
        });
    }

    public function validateByArbitre(Matche $match, User $user): Matche
    {
        if ($user->id !== $match->arbitre_id) {
            throw new \UnauthorizedException('Seul l\'arbitre assigné peut valider ce match.');
        }

        if ($match->score_domicile === null || $match->score_exterieur === null) {
            throw new \RuntimeException('Le score doit être saisi avant la validation.');
        }

        return DB::transaction(function () use ($match) {
            $match->update(['valide_arbitre' => true]);

            Log::info("Validation arbitre pour le match #{$match->id}");

            return $this->checkAndFinalize($match->fresh());
        });
    }

    public function validateByCapitaine(Matche $match, User $user): Matche
    {
        $team = $user->team;

        if (!$team) {
            throw new \RuntimeException('Vous n\'êtes capitaine d\'aucune équipe.');
        }

        $isDomicile = $match->equipe_domicile_id === $team->id;
        $isExterieur = $match->equipe_exterieur_id === $team->id;

        if (!$isDomicile && !$isExterieur) {
            throw new \UnauthorizedException('Votre équipe ne participe pas à ce match.');
        }

        $flag = $isDomicile ? 'valide_capitaine_domicile' : 'valide_capitaine_exterieur';

        if ($match->$flag) {
            throw new \RuntimeException('Vous avez déjà validé ce match.');
        }

        return DB::transaction(function () use ($match, $flag) {
            $match->update([$flag => true]);

            Log::info("Validation capitaine ({$flag}) pour le match #{$match->id}");

            return $this->checkAndFinalize($match->fresh());
        });
    }

    private function checkAndFinalize(Matche $match): Matche
    {
        $allValidated = $match->isFullyValidated();
        $reportComplete = $match->isReportComplete();

        if ($allValidated && $reportComplete) {
            return DB::transaction(function () use ($match) {
                $match->update(['statut' => 'completed']);

                $domicileWins = $match->score_domicile > $match->score_exterieur;
                $exterieurWins = $match->score_exterieur > $match->score_domicile;

                if ($domicileWins) {
                    $match->equipeDomicile->increment('nombre_victoires');
                    $match->equipeExterieur->increment('nombre_defaites');
                } elseif ($exterieurWins) {
                    $match->equipeExterieur->increment('nombre_victoires');
                    $match->equipeDomicile->increment('nombre_defaites');
                }

                if ($match->arbitre && $match->arbitre->refereeProfile) {
                    $match->arbitre->refereeProfile->increment('nombre_matchs_arbitres');
                }

                Log::info("Match #{$match->id} définitivement terminé (validations + rapports). Statistiques mises à jour.");

                return $match->fresh(['equipeDomicile', 'equipeExterieur', 'arbitre']);
            });
        }

        if ($allValidated && !$reportComplete) {
            $match->update(['statut' => 'validated']);
            Log::info("Match #{$match->id} validé mais en attente des rapports d'arbitrage.");
        }

        return $match;
    }
}
