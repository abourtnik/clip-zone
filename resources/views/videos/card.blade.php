<article class="col" x-data="{ hover: false }">
    <div class="position-relative h-100">
        <a href="{{ $video->route }}">
            <div class="position-relative">
                <image-loaded
                    source="{{ $video->thumbnail_url }}"
                    title="{{ $video->title }}"
                    class="img-fluid rounded-4 w-100"
                    :hover="hover"
                ></image-loaded>
                <span class="position-absolute bg-dark fw-bold tw:text-[0.70rem] right-0 bottom-0 m-1 rounded p-1 text-white">
                    {{ $video->duration }}
                </span>
            </div>
            <span class="position-absolute tw:inset-0" @mouseover="hover = true" @mouseleave="hover = false"></span>
        </a>
        <div class="d-flex pt-2">
            <a href="{{ $video->user->route }}" class="position-relative" title={{ $video->user->username }}>
                <img
                    class="rounded-circle tw:w-9"
                    src="{{ $video->user->avatar_url }}"
                    alt="{{ $video->user->username }} avatar"
                />
            </a>
            <div class="ml-2">
                <a
                    href="{{ $video->route }}"
                    class="fw-bolder text-decoration-none position-relative text-break tw:line-clamp-2 text-black"
                    title="{{ $video->title }}"
                >{{ $video->short_title }}</a>
                <a href="{{ $video->user->route }}" class="position-relative text-decoration-none">
                    <small>{{ $video->user->username }}</small>
                </a>
                <small class="text-muted d-block">{{ trans_choice('views', $video->views) }} • {{ $video->published_at->diffForHumans() }}</small>
            </div>
        </div>
    </div>
</article>
