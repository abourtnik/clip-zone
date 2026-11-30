<article class="card mb-3">
    <div class="position-relative d-flex flex-column flex-sm-row align-items-center gap-sm-5 justify-content-between gap-3 px-6 py-4">
        <a
            href="{{ $user->route }}"
            class="text-decoration-none d-flex flex-column flex-sm-row align-items-center gap-sm-5 gap-3 text-black"
        >
            <image-loaded
                source="{{ $user->avatar_url }}"
                title="{{ $user->username }} avatar"
                class="rounded-circle tw:size-[136px]"
            ></image-loaded>
            <div class="text-sm-start text-center">
                <div class="d-flex align-items-center justify-content-center justify-content-sm-start mb-1 gap-1">
                    <h6 class="mb-0">{!! $user->formatted_username !!}</h6>
                    <small class="text-muted">{!! '@'.$user->formatted_slug !!}</small>
                </div>
                <small class="text-muted d-block mb-1">{{ trans_choice('subscribers', $user->subscribers_count) }} • {{ trans_choice('videos', $user->videos_count) }}</small>
                @if ($user->website)
                    <small class="text-muted d-block mb-1">{!! $user->formatted_website !!}</small>
                @endif
                <small class="text-muted d-block">{!! $user->formatted_description !!}</small>
            </div>
            <span class="position-absolute tw:inset-0"></span>
        </a>
    </div>
</article>
