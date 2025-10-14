<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'price_monthly' => 0,
                'price_yearly' => 0,
                'barber_limit' => 1,
                'client_limit' => 50,
            ],
            [
                'name' => 'Pro',
                'price_monthly' => 19.99,
                'price_yearly' => 199.99,
                'barber_limit' => 5,
                'client_limit' => 1000,
            ],
            [
                'name' => 'Premium',
                'price_monthly' => 49.99,
                'price_yearly' => 499.99,
                'barber_limit' => 20,
                'client_limit' => 5000,
            ],
        ];

        foreach ($plans as $planData) {
            Plan::updateOrCreate(
                ['slug' => Str::slug($planData['name'])],
                array_merge($planData, [
                    'slug' => Str::slug($planData['name']),
                ])
            );
        }

    }
}
