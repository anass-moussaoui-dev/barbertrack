<?php

namespace App\Models;

use App\Enums\BarbershopStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barbershop extends Model
{
    use HasFactory;

    protected $casts = [
        'status' => BarbershopStatus::class,
    ];
    protected $fillable = [
        'owner_id',
        'plan_id',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'status',
    ];

    // Relationships
    public function owner()     { return $this->belongsTo(User::class, 'owner_id'); }
    public function plan()      { return $this->belongsTo(Plan::class); }
    public function users()     { return $this->belongsToMany(User::class)->withPivot('role')->withTimestamps(); }
    public function subscriptions() { return $this->hasMany(Subscription::class); }
    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->where('stripe_status', 'active')
            ->latest('current_period_end');
    }

    // Scopes
    public function scopeActive($query)     { return $query->where('status', 'active'); }
    public function scopeInactive($query)   { return $query->where('status', 'inactive'); }
    public function scopeSuspended($query)  { return $query->where('status', 'suspended'); }

}
