<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barbershop;
use App\Models\User;
use App\Models\Plan;

class BarbershopSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure base plans exist
        if (Plan::count() === 0) {
            Plan::factory()->count(3)->create();
        }

        // Ensure at least one owner user exists
        $owner = User::first() ?? User::factory()->create([
            'name' => 'Admin Barber',
            'email' => 'admin@barbertrack.test',
        ]);

        // Create multiple barbershops with relations
        Barbershop::factory()
            ->count(10)
            ->state(fn () => [
                'user_id' => $owner->id,
                    'plan_id' => Plan::inRandomOrder()->first()->id,
            ])
            ->create();
    }
}
