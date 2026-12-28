@use(App\Enums\ProfileSection)

@extends('layouts.default')

@section('title', 'Premium')
@section('description', 'Unleash the full potential of your creative journey with our premium plan. 30 days trial • Then 5 € / month • Cancel anytime')

@section('content')
    <div class="row align-items-center p-3 mx-0">
        <div class="px-sm-4 col-12 px-3 py-4" x-data="{ plan: 1 }">
            @if (session('error'))
                <div class="alert alert-danger">{!! session('error') !!}</div>
            @endif
            <h1 class="fw-bold mb-3 text-center">
                <span class="text-danger">{{ config('app.name') }}</span>
                <span class="text-warning">Premium</span>
            </h1>
            <h2 class="my-5 text-center">
                {{ __('Unleash the full potential of your creative journey with our premium plan') }}
            </h2>
            <h3 class="my-5 text-center">
                @if (! Auth::user()?->premium_subscription)
                    <span>{{ config('plans.trial_period.period') }} {{ __('days trial') }} • {{ __('Then') }}</span>
                @endif
                @foreach ($plans as $plan)
                    <span x-show="plan === {{ $plan->id }}">{{ $plan->price }} / {{ $plan->period }} </span>
                @endforeach
                <span>• {{ __('Cancel anytime') }}</span>
            </h3>
            <div class="row">
                <div class="col-lg-6 col-xl-5 mb-lg-0 col-12 mb-3 h-100">
                    <div class="mb-3">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <h5>{{ __('Billing') }}</h5>
                                <hr/>
                                <div class="d-flex mb-3 gap-2">
                                    @foreach ($plans as $plan)
                                        <button
                                            :class="plan === {{ $plan->id }} ? 'btn-primary' : 'btn-outline-primary'"
                                            class="btn w-100"
                                            @click="plan = {{ $plan->id }}"
                                        >
                                            {{ __(Str::ucfirst($plan->name)) }}
                                        </button>
                                    @endforeach
                                </div>
                                <small class="text-muted">{{ __('Save 2 months with the annual subscription') }}</small>
                            </div>
                        </div>
                    </div>
                    @foreach ($plans as $plan)
                        <div class="card shadow" x-show="plan === {{ $plan->id }}">
                            <div class="card-body">
                                <h5 class="card-title fs-1 text-primary text-center">
                                    {{ $plan->price }} / {{ $plan->period }}
                                </h5>
                            </div>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex align-items-center gap-4 py-3">
                                    <i class="fa-solid fa-upload fa-2x text-danger"></i>
                                    <div class="d-flex flex-column gap-1">
                                        <div class="fw-bold">{{ __('Uploads') }}</div>
                                        {{ __('Unlimited videos uploads and storage space') }}
                                    </div>
                                </li>
                                <li class="list-group-item d-flex align-items-center gap-4 py-3">
                                    <i class="fa-solid fa-download fa-2x text-danger"></i>
                                    <div class="d-flex flex-column gap-1">
                                        <div class="fw-bold">{{ __('Downloads') }}</div>
                                        {{ __('Save videos for when you really need them – like when you’re on a plane or commuting.') }}
                                    </div>
                                </li>
                                <li class="list-group-item d-flex align-items-center gap-4 py-3">
                                    <i class="fa-solid fa-arrow-pointer fa-2x text-danger"></i>
                                    <div class="d-flex flex-column gap-1">
                                        <div class="fw-bold">{{ __('Videos without ads') }}</div>
                                        {{ __('Enjoy your favorite content even more, without ads') }}
                                    </div>
                                </li>
                            </ul>
                            <div class="card-body py-3 text-center">
                                @if (Auth::user()?->has_current_subscription)
                                    <div class="alert alert-success">
                                        {!! __('premium.exist', ['route' => route('profile.edit', ['section' => ProfileSection::SUBSCRIPTION])]) !!}
                                    </div>
                                @elseif (Auth::user()?->premium_subscription)
                                    <a
                                        href="{{ route('premium.subscribe', $plan) }}"
                                        class="btn btn-primary fs-5 w-100"
                                    >{{ __('premium.get', ['app_name' => config('app.name')]) }}</a>
                                    <div class="text-muted mt-3 text-sm">
                                        <p class="fw-bold">
                                            {{ __('premium.billing_without_trial', ['date' => now()->translatedFormat('j F Y'), 'period' => $plan->period]) }}
                                        </p>
                                        {{ __('You will be charged automatically at the end of each period.') }} {{ __('Payments won\'t be refunded for partial billing periods. Cancel anytime from your account.') }}
                                    </div>
                                @else
                                    <a
                                        href="{{ route('premium.subscribe', $plan) }}"
                                        class="btn btn-primary fs-5 w-100"
                                    >{{ __('Start Trial') }}</a>
                                    <div class="text-muted mt-3 text-sm">
                                        <p class="fw-bold">
                                            {{ __('premium.billing', ['date' => now()->add('days', config('plans.trial_period.period'))->translatedFormat('j F Y'), 'period' => $plan->period]) }}
                                        </p>
                                        {{ __('You will be charged automatically at the end of each period.') }} {{ __('Payments won\'t be refunded for partial billing periods. Cancel anytime from your account.') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="col-lg-6 col-xl-7 col-12 h-100">
                    @if (! Auth::user()?->premium_subscription)
                        <div
                            class="card card-body d-flex justify-content-center align-content-center mb-3 h-50 bg-white">
                            <div class="d-flex step gap-2">
                                <div class="d-flex align-items-center flex-column">
                                    <div
                                        class="d-flex align-items-center justify-content-center rounded-circle bg-success tw:size-8">
                                        <i class="fa fa-gift text-white"></i>
                                    </div>
                                    <div class="tw:bg-gray-200 tw:w-1 tw:h-20">
                                        <div class="bg-success tw:rounded-b-sm h-50"></div>
                                    </div>
                                </div>
                                <div>
                                    <p class="fw-bold mb-1">
                                        {{ __('premium.trial_period', ['days' => config('plans.trial_period.period')]) }}
                                    </p>
                                    <small
                                        class="text-muted text-sm">{{ __('Start your free trial of ' .config('app.name'). ' Premium and enjoy all premium features.') }}</small>
                                </div>
                            </div>
                            <div class="d-flex step gap-2">
                                <div class="d-flex align-items-center flex-column">
                                    <div
                                        class="d-flex align-items-center justify-content-center rounded-circle tw:border-1 tw:border-gray-400 tw:size-8">
                                        <i class="far fa-bell"></i>
                                    </div>
                                    <div class="tw:bg-gray-200 tw:w-1 tw:h-20"></div>
                                </div>
                                <div>
                                    <p class="fw-bold mb-1">
                                        {{ now()->add('days', config('plans.trial_period.period'))->sub('days', config('plans.trial_period.email_reminder'))->translatedFormat('j F Y') }}
                                    </p>
                                    <small
                                        class="text-muted">{{ __('premium.email_reminder', ['days' => config('plans.trial_period.email_reminder'), 'app_name' => config('app.name')]) }}</small>
                                </div>
                            </div>
                            <div class="d-flex step gap-2">
                                <div class="d-flex align-items-center flex-column">
                                    <div
                                        class="d-flex align-items-center justify-content-center rounded-circle tw:border-1 tw:border-gray-400 tw:size-8">
                                        <i class="fa fa-star text-warning"></i>
                                    </div>
                                </div>
                                <div>
                                    <p class="fw-bold mb-1">
                                        {{ now()->add('days', config('plans.trial_period.period'))->translatedFormat('j F Y') }}
                                    </p>
                                    <small
                                        class="text-muted">{{ __('Your subscription begins unless you canceled it during the trial period.') }}</small>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div @class(['card h-50', 'h-100' => Auth::user()?->premium_subscription])>
                        <div class="card-header h5 text-center">{{ __('Plans comparison') }}</div>
                        <div class="card-body">
                            <table class="table" style="--table-cell-padding-y: 0.6rem">
                                <thead>
                                <tr>
                                    <th scope="col"></th>
                                    <th scope="col">{{ __('Free plan') }}</th>
                                    <th scope="col">{{ __('Premium plan') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr class="py-4">
                                    <td class="fw-bold">{{ __('Max Video Uploads') }}</td>
                                    <td>{{ config('plans.free.max_uploads') }}</td>
                                    <td>{{ __('Unlimited') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">{{ __('Max File Size Per Upload') }}</td>
                                    <td>@size(config('plans.free.max_file_size'))</td>
                                    <td>@size(config('plans.premium.max_file_size'))</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">{{ __('Video Storage Space') }}</td>
                                    <td>@size(config('plans.free.max_videos_storage'))</td>
                                    <td>{{ __('Unlimited') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">{{ __('Downloads') }}</td>
                                    <td>
                                        <i class="fa-solid fa-xmark fs-4 text-gray-500"></i>
                                    </td>
                                    <td>
                                        <i class="fa-solid fa-check fs-4 text-black"></i>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">{{ __('Ads on videos') }}</td>
                                    <td>
                                        <i class="fa-solid fa-check fs-4 text-black"></i>
                                    </td>
                                    <td>
                                        <i class="fa-solid fa-xmark fs-4 text-gray-500"></i>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
