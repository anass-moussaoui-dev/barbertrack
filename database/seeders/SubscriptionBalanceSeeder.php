<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subscription;
use App\Models\SubscriptionBalance;

class SubscriptionBalanceSeeder extends Seeder
{
    public function run(): void
    {
        Subscription::all()->each(function ($subscription) {
            SubscriptionBalance::updateOrCreate(
                ['subscription_id' => $subscription->id],
                [
                    'total_appointments' => $subscription->plan->barber_limit * 50, // example logic
                    'used_appointments' => 0,
                    'total_reminder_credits' => $subscription->plan->whatsapp_notifications_limit ?? 50,
                    'used_reminder_credits' => 0,
                    'metadata' => [
                        'created_by_seeder' => true,
                    ],
                ]
            );
        });
    }
}
