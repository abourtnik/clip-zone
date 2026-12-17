<div class="h-100">
    <div class="col-12">
        <h2>{{ __('Subscription') }}</h2>
        <p class="text-muted">{{ __('Manage my subscription') }}</p>
    </div>
    <div class="card card-body">
        @if ($user->premium_subscription)
            <div class="alert alert-info w-100">
                <div class="d-flex justify-content-between flex-column flex-sm-row gap-2">
                    <div class="fw-bold">
                        {{ __('My subscription') }} : {{ $user->premium_subscription->plan->price }} / {{ $user->premium_subscription->plan->period }}
                    </div>
                    <div>
                        <span>{{ __('Status') }} :</span>
                        <strong @class(['text-danger' => ! $user->premium_subscription->is_active, 'text-success' => $user->premium_subscription->is_active])>
                            {{ $user->premium_subscription->status }}
                        </strong>
                    </div>
                </div>
                <hr />
                @if ($user->premium_subscription->is_canceled)
                    <p>
                        {{ __('Your subscription was canceled the') }}
                        <strong>{{ $user->premium_subscription->ends_at->translatedFormat('d F Y') }}</strong>
                    </p>
                    <a class="btn btn-primary" href="{{ route('pages.premium') }}">
                        {{ __('Renew my subscription') }}
                    </a>
                @elseif ($user->premium_subscription->is_trial_canceled)
                    <p>{{ __('You have canceled your subscription') }}</p>
                    <p>
                        {{ __('It will be automatically suspended after the') }} :
                        <strong
                        >{{ $user->premium_subscription->ends_at->translatedFormat('d F Y') }}</strong
                        >.
                    </p>
                    <a class="btn btn-primary" href="{{ $billing_profile_url }}">
                        {{ __('Reactivate my subscription') }}
                    </a>
                @elseif ($user->premium_subscription->on_trial)
                    <p>
                        {{ __('You are currently on trial period until') }} {{ $user->premium_subscription->trial_ends_at->translatedFormat('d F Y') }}
                    </p>
                    <a class="btn btn-primary" href="{{ $billing_profile_url }}">
                        {{ __('Cancel my subscription') }}
                    </a>
                @elseif ($user->premium_subscription->is_unpaid)
                    <p class="text-danger fw-bold">
                        Your last payment the
                        <strong>{{ $user->premium_subscription->next_payment->subDay()->translatedFormat('d F Y') }}</strong>
                        was unsuccessful.
                    </p>
                    <p class="text-danger fw-bold">
                        {{ __('Please update your payment method to continue to profit premium features') }}
                    </p>
                    <a class="btn btn-primary" href="{{ $billing_profile_url }}">
                        {{ __('Update payment information') }}
                    </a>
                @else
                    <p>
                        {{ __('Your next bank debit will be on') }} :
                        <strong>{{ $user->premium_subscription->next_payment->translatedFormat('d F Y') }}</strong>
                    </p>
                    <a class="btn btn-primary" href="{{ $billing_profile_url }}">
                        {{ __('Manage my subscription') }}
                    </a>
                @endif
            </div>
        @else
            <div class="alert alert-primary mb-0">
                <p class="mb-2">
                    {{ __('You don’t have an active Premium subscription yet.') }}
                </p>
                <a
                    class="btn btn-warning btn-sm fw-bold align-items-center gap-2 text-white"
                    href="{{ route('pages.premium') }}"
                >
                    <i class="fa-solid fa-star"></i>
                    <span>{{ __('Become premium') }}</span>
                </a>
            </div>
        @endif
    </div>
</div>
