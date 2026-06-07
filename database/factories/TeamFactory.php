<?php

namespace Database\Factories;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Team>
 */
class TeamFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom_equipe' => $this->faker->unique()->words(3, true) . ' FC',
            'ville' => $this->faker->randomElement(['Alger', 'Oran', 'Constantine', 'Annaba', 'Blida']),
            'adresse' => $this->faker->address(),
            'nombre_victoires' => $this->faker->numberBetween(0, 20),
            'nombre_defaites' => $this->faker->numberBetween(0, 10),
            'reputation_score' => 0,
            'reputation_count' => 0,
            'capitaine_id' => User::factory(['type' => 'capitaine']),
        ];
    }
}
