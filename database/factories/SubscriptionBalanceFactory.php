<?php

namespace Database\Factories;

use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SubscriptionBalance>
 */
class SubscriptionBalanceFactory extends Factory
{

    protected $model = \App\Models\SubscriptionBalance::class;


    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $totalAppointments = $this->faker->numberBetween(50, 1000);
        $totalReminders = $this->faker->numberBetween(50, 500);

        return [
            'subscription_id' => Subscription::factory(),
            'total_appointments' => $totalAppointments,
            'used_appointments' => $this->faker->numberBetween(0, $totalAppointments),
            'total_reminder_credits' => $totalReminders,
            'used_reminder_credits' => $this->faker->numberBetween(0, $totalReminders),
            'metadata' => [
                'notes' => $this->faker->sentence(),
            ],
        ];
    }
}
