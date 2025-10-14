<?php

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Plan>
 */
class PlanFactory extends Factory
{
    protected $model = Plan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->unique()->randomElement(['Starter', 'Standard', 'Business']);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'price_monthly' => $this->faker->randomFloat(2, 0, 100),
            'price_yearly' => $this->faker->randomFloat(2, 0, 1000),
            'barber_limit' => $this->faker->numberBetween(1, 20),
            'client_limit' => $this->faker->numberBetween(50, 5000),
        ];
    }
}
