<article
    @class(['d-flex flex-wrap flex-sm-nowrap position-relative gap-0 gap-sm-2 suggested_video', 'mb-4 mb-sm-2' => ! isset($playlist_video)])
    x-data="{ hover: false }"
>
    <a href="{{ $video->route }}">
        <div class="position-relative">
            <image-loaded
                source="{{ $video->thumbnail_url }}"
                title="{{ $video->title }}"
                class="rounded-1-sm"
                :hover="hover"
            ></image-loaded>
            <small
                class="position-absolute bg-dark fw-bold right-0 bottom-0 m-1 rounded p-1 text-white"
                style="font-size: 0.7rem"
            >
                {{ $video->duration }}
            </small>
        </div>
        <span @mouseover="hover = true" @mouseleave="hover = false" style="position: absolute; inset: 0"></span>
    </a>
    <div class="px-sm-0 px-2 pt-2">
        <div class="d-flex gap-2">
            <a
                href="{{ $video->user->route }}"
                style="height: 36px"
                class="position-relative d-block d-sm-none"
                title={{ $video->user->username }}
            >
                <img
                    class="rounded-circle"
                    src="{{ $video->user->avatar_url }}"
                    alt="{{ $video->user->username }} avatar"
                    style="width: 36px; max-width: none"
                />
            </a>
            <div>
                <a
                    href="{{ $video->route }}"
                    class="d-block fw-bold position-relative text-decoration-none text-break mb-1 overflow-hidden text-sm text-black"
                    title="{{ $video->title }}"
                    style="max-height: 40px"
                >
                    {{ Str::limit($video->title, 50) }}
                </a>
                <a
                    href="{{ $video->user->route }}"
                    class="d-block text-muted position-relative text-decoration-none text-sm"
                    title="{{ $video->user->username }}"
                >
                    {{ $video->user->username }}
                </a>
                <div class="d-flex align-items-center text-muted flex-wrap gap-1 text-sm">
                    <div>{{ trans_choice('views', $video->views) }}</div>
                    <div>•</div>
                    <div>{{ $video->date->diffForHumans() }}</div>
                </div>
            </div>
        </div>
    </div>
</article>
