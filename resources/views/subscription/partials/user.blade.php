<article class="col-sm-6 col-md-4 col-lg-3 col-xl-2">
    <div class="position-relative card">
        <a href="{{ $user->route }}" class="text-decoration-none">
            <div class="card-body d-flex flex-column align-items-center gap-1">
                <image-loaded
                    source="{{ $user->avatar_url }}"
                    title="{{ $user->username }} avatar"
                    class="rounded-circle tw:size-20"
                ></image-loaded>
                <strong class="text-black">{{ $user->username }}</strong>
                <div class="text-muted">{{ trans_choice('subscribers', $user->subscribers_count) }}</div>
            </div>
            <span style="position: absolute; inset: 0"></span>
        </a>
        @auth
            <subscribe-button is-subscribed="false" user="{{ $user->id }}" size="sm" class="position-relative mx-auto mb-2" />
        @else
            <button
                type="button"
                class="btn btn-dark rounded-4 btn-sm position-relative mx-auto mb-2 px-3"
                data-bs-toggle="popover"
                data-bs-placement="right"
                data-bs-title="{{ __('Want to subscribe to this channel ?') }}"
                data-bs-trigger="focus"
                data-bs-html="true"
                tabindex="0"
                data-bs-content="{{ __('Sign in to subscribe to this channel.') }}<hr><a href='/login' class='btn btn-primary btn-sm'>{{ __('Sign In') }}</a>"
            >
                {{ __('Subscribe') }}
            </button>
        @endauth
    </div>
</article>
