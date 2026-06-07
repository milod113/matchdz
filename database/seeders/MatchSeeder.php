<?php

namespace Database\Seeders;

use App\Models\Matche;
use App\Models\Referee;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;

class MatchSeeder extends Seeder
{
    public function run(): void
    {
        Matche::query()->delete();
        Referee::query()->delete();

        $faker = Faker::create('fr_FR');

        $teams = Team::all();
        $arbitres = User::where('type', 'arbitre')->get();

        foreach ($arbitres as $arbitre) {
            Referee::firstOrCreate(
                ['user_id' => $arbitre->id],
                [
                    'numero_licence' => 'LIC-' . str_pad($arbitre->id, 5, '0', STR_PAD_LEFT),
                    'niveau' => $faker->randomElement(['Régional', 'Amateur', 'Fédéral']),
                    'nombre_matchs_arbitres' => 0,
                    'disponible' => $faker->boolean(80),
                ]
            );
        }

        $matchsParStatut = [
            'pending' => 15,
            'played' => 20,
            'validated' => 25,
            'disputed' => 5,
        ];

        $matchCount = 0;

        foreach ($matchsParStatut as $statut => $nombre) {
            for ($i = 0; $i < $nombre; $i++) {
                $equipeDomicile = $teams->random();
                $equipeExterieur = $teams->where('id', '!=', $equipeDomicile->id)->random();

                $arbitre = $arbitres->random();

                $scoreDomicile = null;
                $scoreExterieur = null;
                $valideArbitre = false;
                $valideCapitaineDomicile = false;
                $valideCapitaineExterieur = false;

                if ($statut !== 'pending') {
                    $scoreDomicile = $faker->numberBetween(0, 6);
                    $scoreExterieur = $faker->numberBetween(0, 6);
                }

                if ($statut === 'played') {
                    $valideArbitre = $faker->boolean(70);
                    $valideCapitaineDomicile = $faker->boolean(70);
                    $valideCapitaineExterieur = $faker->boolean(70);
                } elseif ($statut === 'validated') {
                    $valideArbitre = true;
                    $valideCapitaineDomicile = true;
                    $valideCapitaineExterieur = true;
                } elseif ($statut === 'disputed') {
                    $valideArbitre = $faker->boolean(50);
                    $valideCapitaineDomicile = $faker->boolean(50);
                    $valideCapitaineExterieur = $faker->boolean(50);
                    if ($valideArbitre && $valideCapitaineDomicile && $valideCapitaineExterieur) {
                        $valideCapitaineExterieur = false;
                    }
                }

                Matche::create([
                    'equipe_domicile_id' => $equipeDomicile->id,
                    'equipe_exterieur_id' => $equipeExterieur->id,
                    'arbitre_id' => $arbitre->id,
                    'score_domicile' => $scoreDomicile,
                    'score_exterieur' => $scoreExterieur,
                    'valide_arbitre' => $valideArbitre,
                    'valide_capitaine_domicile' => $valideCapitaineDomicile,
                    'valide_capitaine_exterieur' => $valideCapitaineExterieur,
                    'statut' => $statut,
                    'date_match' => $faker->dateTimeBetween('-3 months', '+2 months'),
                ]);

                $matchCount++;
            }
        }

        $this->recalculerStatistiquesEquipes();

        $this->command->info("{$matchCount} matchs créés avec statuts variés");
    }

    private function recalculerStatistiquesEquipes(): void
    {
        $teams = Team::all();

        foreach ($teams as $team) {
            $matchsValides = Matche::where('statut', 'validated')
                ->where(function ($query) use ($team) {
                    $query->where('equipe_domicile_id', $team->id)
                        ->orWhere('equipe_exterieur_id', $team->id);
                })
                ->get();

            $victoires = 0;
            $defaites = 0;

            foreach ($matchsValides as $match) {
                $estDomicile = $match->equipe_domicile_id === $team->id;
                $scoreEquipe = $estDomicile ? $match->score_domicile : $match->score_exterieur;
                $scoreAdversaire = $estDomicile ? $match->score_exterieur : $match->score_domicile;

                if ($scoreEquipe > $scoreAdversaire) {
                    $victoires++;
                } elseif ($scoreEquipe < $scoreAdversaire) {
                    $defaites++;
                }
            }

            $team->update([
                'nombre_victoires' => $victoires,
                'nombre_defaites' => $defaites,
            ]);
        }

        $this->command->info('Statistiques des équipes recalculées selon les matchs validés');
    }
}
