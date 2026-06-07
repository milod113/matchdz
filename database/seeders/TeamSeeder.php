<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        Team::query()->delete();

        $faker = Faker::create('fr_FR');

        $nomsEquipes = [
            'MC Oran', 'USM Alger', 'CR Belouizdad', 'JS Kabylie', 'ES Sétif',
            'USM Annaba', 'MC Alger', 'WA Tlemcen', 'ASO Chlef', 'CS Constantine',
            'MO Béjaïa', 'USM Blida', 'NA Hussein Dey', 'RC Relizane', 'AS Aïn M\'lila',
            'NC Magra', 'Olympique Akbou', 'MC El Eulma', 'US Biskra', 'JS Saoura',
            'Paradou AC', 'RC Arbaâ', 'USM El Harrach', 'CA Batna'
        ];

        $villes = [
            'Oran', 'Alger', 'Alger', 'Tizi Ouzou', 'Sétif',
            'Annaba', 'Alger', 'Tlemcen', 'Chlef', 'Constantine',
            'Béjaïa', 'Blida', 'Alger', 'Relizane', 'Aïn M\'lila',
            'Magra', 'Akbou', 'El Eulma', 'Biskra', 'Béchar',
            'Alger', 'Arbaâ', 'El Harrach', 'Batna'
        ];

        $capitaines = User::where('type', 'capitaine')->get();

        foreach ($nomsEquipes as $index => $nomEquipe) {
            $capitaine = $capitaines[$index] ?? $capitaines->random();

            $victoires = $faker->numberBetween(5, 45);
            $defaites = $faker->numberBetween(3, 30);

            Team::create([
                'nom_equipe' => $nomEquipe,
                'ville' => $villes[$index],
                'adresse' => $faker->address(),
                'nombre_victoires' => $victoires,
                'nombre_defaites' => $defaites,
                'capitaine_id' => $capitaine->id,
            ]);
        }

        $this->command->info('24 équipes créées avec des capitaines');
    }
}
