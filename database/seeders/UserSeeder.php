<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'owner@barbertrack.test'],
            [
                'name' => 'Owner Barber',
                'password' => Hash::make('password123'), // always hashed
                'role' => 'owner', // if you have a role column
            ]
        );

        User::factory()->count(5)->create([
            'role' => 'owner',
        ]);

        User::factory()->count(10)->create([
            'role' => 'client',
        ]);
    }
}
