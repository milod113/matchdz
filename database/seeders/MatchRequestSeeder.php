<?php

namespace Database\Seeders;

use App\Models\MatchRequest;
use App\Models\Team;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class MatchRequestSeeder extends Seeder
{
    public function run(): void
    {
        MatchRequest::query()->delete();

        $faker = Faker::create('fr_FR');
        $teams = Team::all();

        $statuts = [
            'pending' => 10,
            'accepted' => 8,
            'rejected' => 5,
            'cancelled' => 3,
        ];

        $count = 0;

        foreach ($statuts as $statut => $nombre) {
            for ($i = 0; $i < $nombre; $i++) {
                $equipeDemandeuse = $teams->random();
                $equipeReceveuse = $teams->where('id', '!=', $equipeDemandeuse->id)->random();

                $creator = $equipeDemandeuse->capitaine;

                $responder = null;
                $respondedAt = null;

                if ($statut !== 'pending' && $statut !== 'cancelled') {
                    $responder = $equipeReceveuse->capitaine;
                    $respondedAt = $faker->dateTimeBetween('-1 month', 'now');
                }

                MatchRequest::create([
                    'equipe_demandeuse_id' => $equipeDemandeuse->id,
                    'equipe_receveuse_id' => $equipeReceveuse->id,
                    'statut' => $statut,
                    'date_proposee' => $faker->dateTimeBetween('now', '+2 months'),
                    'message' => $faker->optional(0.7)->sentence(10),
                    'created_by' => $creator->id,
                    'responded_by' => $responder?->id,
                    'responded_at' => $respondedAt,
                ]);

                $count++;
            }
        }

        $this->command->info("{$count} demandes de match créées");
    }
}
