<?php

namespace Database\Factories;

use App\Models\Matche;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Matche>
 */
class MatcheFactory extends Factory
{
    public function definition(): array
    {
        return [
            'equipe_domicile_id' => Team::factory(),
            'equipe_exterieur_id' => Team::factory(),
            'arbitre_id' => User::factory(['type' => 'arbitre']),
            'score_domicile' => null,
            'score_exterieur' => null,
            'valide_arbitre' => false,
            'valide_capitaine_domicile' => false,
            'valide_capitaine_exterieur' => false,
            'rapport_arbitrage_complet' => false,
            'statut' => 'pending',
            'date_match' => $this->faker->dateTimeBetween('now', '+1 month'),
        ];
    }

    public function played(): static
    {
        return $this->state(fn (array $attributes) => [
            'score_domicile' => $this->faker->numberBetween(0, 5),
            'score_exterieur' => $this->faker->numberBetween(0, 5),
            'statut' => 'played',
        ]);
    }

    public function validated(): static
    {
        return $this->state(fn (array $attributes) => [
            'score_domicile' => $this->faker->numberBetween(0, 5),
            'score_exterieur' => $this->faker->numberBetween(0, 5),
            'valide_arbitre' => true,
            'valide_capitaine_domicile' => true,
            'valide_capitaine_exterieur' => true,
            'statut' => 'validated',
        ]);
    }
}
