<?php

namespace Database\Factories;

use App\Models\Trajet;
use App\Models\User;
use App\Models\Ville;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trajet>
 */
class TrajetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'ville_id' => Ville::factory(),
            'titre' => 'Trajet ' . fake()->city() . ' - ' . fake()->city(),
            'description' => fake()->paragraph(),
            'point_rdv' => fake()->streetAddress(),
            'prix_place' => fake()->randomFloat(2, 5, 45),
            'places_disponibles' => fake()->numberBetween(1, 4),
            'date_depart' => fake()->dateTimeBetween('+1 day', '+1 month'),
            'disponible' => true,
        ];
    }
}
