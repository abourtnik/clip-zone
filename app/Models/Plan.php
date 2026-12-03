<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Database\Factories\PlanFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperPlan
 */
class Plan extends Model
{
    /** @use HasFactory<PlanFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'price' => MoneyCast::class.':0',
    ];

    public function period(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->duration === 1 ? __('month') : __('year')
        );
    }

    public function name(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => __($value)
        );
    }

    public function billingFrequency(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->duration === 1 ? __('monthly') : __('yearly')
        );
    }
}
