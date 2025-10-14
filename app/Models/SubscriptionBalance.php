<?php

namespace App\Models;

use Database\Factories\SubscriptionBalanceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionBalance extends Model
{
    /** @use HasFactory<SubscriptionBalanceFactory> */
    use HasFactory;

    protected $fillable = [
        'subscription_id',
        'total_appointments',
        'used_appointments',
        'total_reminder_credits',
        'used_reminder_credits',
        'metadata',
    ];


    protected $casts = [
        'metadata' => 'array',
    ];

    // Relations
    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    // Appointments
    public function incrementUsedAppointments(int $count = 1)
    {
        $this->used_appointments += $count;
        $this->save();
    }

    public function remainingAppointments(): int
    {
        return $this->total_appointments - $this->used_appointments;
    }

    // Reminder credits
    public function incrementUsedReminderCredits(int $count = 1)
    {
        $this->used_reminder_credits += $count;
        $this->save();
    }

    public function remainingReminderCredits(): int
    {
        return $this->total_reminder_credits - $this->used_reminder_credits;
    }
}
