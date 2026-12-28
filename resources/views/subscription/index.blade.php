@extends('layouts.default')

@section('title', 'Subscriptions')

@section('content')
        @auth
            @if (! $subscription_count)
                <div class="p-4">
                    <div class="alert alert-success fw-bold">{{ __('Begin with subscribe to your first channel') }}</div>
                    <div class="row gx-3 gy-3">
                        @each('subscription.partials.user', $users, 'user')
                    </div>
                </div>
            @else
                <div class="p-0 p-sm-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 p-3">
                        <h3 class="mb-0">{{ __('Latest') }}</h3>
                        <a href="{{ route('subscription.manage') }}" class="btn btn-primary">
                            <i class="fa-solid fa-users"></i>
                            {{ __('Manage') }}
                        </a>
                    </div>
                    <videos-area url="{{ route('me.subscriptions-videos') }}" />
                </div>
            @endif
        @else
            <div class="h-full">
                <div class="row align-items-center mt-5 h-75">
                    <div class="offset-1 col-xxl-8 offset-xxl-2 bg-light col-10 border border-1">
                        <div class="row">
                            <div class="d-none d-lg-flex border-end d-flex justify-content-center align-items-center col-6 border-gray-200 bg-white px-0">
                                <img
                                    class="img-fluid"
                                    src="{{ asset('images/pages/subscriptions.png') }}"
                                    alt="Subscriptions"
                                />
                            </div>
                            <div class="col-lg-6 px-sm-5 d-flex align-items-center justify-content-center col-12 px-3 py-5 text-center">
                                <div>
                                    <h1 class="h3 fw-normal mb-3">{{ __('Don’t miss new videos') }}</h1>
                                    <p class="text-muted">{{ __('Sign In to see updates from your favorite channels') }}</p>
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-5 text-uppercase">
                                        {{ __('Sign In') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
@endsection
