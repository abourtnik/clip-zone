<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class PremiumController extends Controller
{
    public function subscribe(Plan $plan)
    {
        $checkoutOptions = [
            'success_url' => route('pages.home', ['premium' => true]),
            'cancel_url' => route('pages.premium'),
            'billing_address_collection' => 'required',
            'automatic_tax' => [
                'enabled' => true,
            ],
            'payment_method_types' => [
                'card',
            ],
            'payment_method_collection' => 'always',
            'subscription_data' => [
                'trial_period_days' => config('plans.trial_period.period'),
            ],
            'customer_update' => [
                'address' => 'auto',
            ],
        ];

        if (Auth::user()->premium_subscription) {
            Arr::forget($checkoutOptions, 'subscription_data');
        }

        if (is_null($plan->stripe_id)) {
            throw new \Exception('Please configure Stripe before continue : https://stripe.com');
        }

        return Auth::user()->newSubscription($plan->id, $plan->stripe_id)
            ->allowPromotionCodes()
            ->checkout($checkoutOptions);
    }
}
