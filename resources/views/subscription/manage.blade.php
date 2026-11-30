@extends('layouts.default')

@section('title', __('My Subscriptions'))

@section('content')
    @if ($subscriptions->count())
        <h3 class="mb-4">{{ __('My Subscriptions') }}</h3>
    @endif
    <div class="container">
        @forelse ($subscriptions as $user)
            <article class="card mb-3">
                <div class="position-relative d-flex flex-column flex-sm-row align-items-center gap-sm-5 justify-content-between gap-3 px-6 py-4">
                    <a
                        href="{{ $user->route }}"
                        class="text-decoration-none d-flex flex-column flex-sm-row align-items-center gap-sm-5 gap-3"
                    >
                        <img
                            style="width: 136px"
                            class="rounded-circle"
                            src="{{ $user->avatar_url }}"
                            alt="{{ $user->username }} avatar"
                        />
                        <div class="text-sm-start text-center">
                            <h6 class="mb-1">{{ $user->username }}</h6>
                            <small class="text-muted d-block mb-1">{{ trans_choice('subscribers', $user->subscribers_count) }} • {{ trans_choice('videos', $user->videos_count) }}</small>
                            <small class="text-muted d-block">{{ $user->short_description }}</small>
                        </div>
                        <span style="position: absolute; inset: 0"></span>
                    </a>
                    <subscribe-button user="{{ $user->id }}" size="sm" class="position-relative mb-2" />
                </div>
            </article>
        @empty
            <div class="col-md-10 offset-md-1 col-12">
                <div class="card h-full shadow">
                    <div class="card-body">
                        <div class="text-center">
                            <i class="fa-brands fa-youtube fa-4x mb-3"></i>
                            <h5 class="mb-3">{{ __('Don’t miss new videos') }}</h5>
                            <p class="text-muted">{{ __('Begin with subscribe to your first channel') }}</p>
                            <a
                                href="{{ route('subscription.discover') }}"
                                class="btn btn-outline-primary rounded-5 text-uppercase"
                            >
                                {{ __('Discover new channels') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection
