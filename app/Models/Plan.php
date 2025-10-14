<?php

namespace App\Models;

use Database\Factories\PlanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    /** @use HasFactory<PlanFactory> */
    use HasFactory;

    use HasFactory;

    protected $fillable = [
        'name','slug','price_monthly','price_yearly','barber_limit','client_limit'
    ];

    public function features()
    {
        return $this->hasMany(PlanFeature::class);
    }

}
