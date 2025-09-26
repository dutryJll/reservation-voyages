<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Voyage>
 */
class VoyageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'destination' => $this->faker->city(),
        'prix' => $this->faker->numberBetween(300, 1500),
        'date_depart' => $this->faker->date(),
        'date_retour' => $this->faker->date(),
        ];
    }
}
