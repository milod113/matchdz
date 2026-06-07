<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Matche;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DisputeController extends Controller
{
    public function index()
    {
        $disputedMatches = Matche::with(['equipeDomicile.capitaine', 'equipeExterieur.capitaine', 'arbitre'])
            ->where('statut', 'disputed')
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        return view('admin.disputes.index', compact('disputedMatches'));
    }

    public function show(Matche $match)
    {
        if ($match->statut !== 'disputed') {
            abort(404, 'Ce match n\'est pas en litige.');
        }

        $match->load(['equipeDomicile.capitaine', 'equipeExterieur.capitaine', 'arbitre']);

        return view('admin.disputes.show', compact('match'));
    }

    public function forceValidate(Matche $match)
    {
        if ($match->statut !== 'disputed') {
            return redirect()->back()->with('error', 'Ce match n\'est pas en litige.');
        }

        DB::transaction(function () use ($match) {
            $match->update([
                'statut' => 'validated',
                'valide_arbitre' => true,
                'valide_capitaine_domicile' => true,
                'valide_capitaine_exterieur' => true,
            ]);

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

            Log::info("Match #{$match->id} forcé comme validé par l'admin #" . auth()->id());
        });

        return redirect()->route('admin.disputes.index')
            ->with('success', "Le match #{$match->id} a été forcé comme validé. Les statistiques ont été mises à jour.");
    }

    public function cancel(Matche $match)
    {
        if ($match->statut !== 'disputed') {
            return redirect()->back()->with('error', 'Ce match n\'est pas en litige.');
        }

        DB::transaction(function () use ($match) {
            $match->update([
                'statut' => 'cancelled',
                'score_domicile' => null,
                'score_exterieur' => null,
                'valide_arbitre' => false,
                'valide_capitaine_domicile' => false,
                'valide_capitaine_exterieur' => false,
            ]);

            Log::info("Match #{$match->id} annulé par l'admin #" . auth()->id());
        });

        return redirect()->route('admin.disputes.index')
            ->with('success', "Le match #{$match->id} a été annulé.");
    }

    public function markAsDisputed(Matche $match)
    {
        $match->update(['statut' => 'disputed']);

        return redirect()->route('admin.matches.show', $match)
            ->with('success', "Le match #{$match->id} a été marqué comme litige.");
    }
}
