<?php

namespace Database\Factories;

use App\Enums\BarbershopStatus;
use App\Models\Barbershop;
use App\Models\User;
use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

class BarbershopFactory extends Factory
{
    protected $model = Barbershop::class;

    public function definition(): array
    {

        return [
            'user_id' => User::factory(),
            'plan_id' => Plan::inRandomOrder()->value('id') ?? Plan::factory(),
            'name' => $this->faker->company . ' Barbershop',
            'slug' => $this->faker->unique()->slug(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'city' => $this->faker->city(),
            'country' => $this->faker->country(),
            'logo' => $this->faker->imageUrl(200, 200, 'barber', true),
            'status' => $this->faker->randomElement(BarbershopStatus::values()),
            'description' => $this->faker->sentence(10),
            'barber_limit' => $this->faker->numberBetween(1, 10),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    // Quick states
    public function active(): static
    {
        return $this->state(fn() => ['status' => 'active']);
    }

    public function trial(): static
    {
        return $this->state(fn() => ['status' => 'trial']);
    }

    public function suspended(): static
    {
        return $this->state(fn() => ['status' => 'suspended']);
    }
}
