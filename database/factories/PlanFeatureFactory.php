<?php

namespace Database\Factories;

use App\Models\PlanFeature;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PlanFeature>
 */
class PlanFeatureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word(),
            'slug' => $this->faker->unique()->slug(),
            'price_monthly' => $this->faker->numberBetween(0, 50),
            'price_yearly' => $this->faker->numberBetween(0, 500),
            'barber_limit' => $this->faker->numberBetween(1, 10),
            'client_limit' => $this->faker->numberBetween(10, 1000),
        ];
    }
}
