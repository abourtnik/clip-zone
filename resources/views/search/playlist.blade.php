<article class="d-flex flex-column flex-sm-row position-relative card mb-3">
    <a href="{{ $playlist->route }}" class="col-sm-6 col-lg-5 col-xl-4 col-12">
        <div class="position-relative h-100">
            @if ($playlist->first_video)
                <img
                    class="img-fluid tw:object-cover h-100 w-100"
                    src="{{ $playlist->first_video->thumbnail_url }}"
                    alt="{{ $playlist->title }}"
                />
            @else
                <div class="bg-secondary d-flex justify-content-center align-items-center tw:w-[300px] tw:h-[200px] text-white">
                    <i class="fa-solid fa-image fa-2x"></i>
                </div>
            @endif
            <small class="position-absolute fs-6 bg-dark right-0 bottom-0 p-2 text-white"> Playlist </small>
        </div>
        <span class="position-absolute tw:inset-0"></span>
    </a>
    <div class="col-sm-6 col-lg-7 col-xl-8 col-12 p-3">
        <h6 class="mb-1">{{ $playlist->title }}</h6>
        <small class="text-muted">{{ trans_choice('videos', $playlist->videos_count) }} • {{ $playlist->created_at->diffForHumans() }}</small>
        <a
            href="{{ $playlist->user->route }}"
            class="d-flex align-items-center text-muted position-relative text-decoration-none my-3 gap-2 text-sm"
        >
            <img
                class="rounded-circle img-fluid tw:w-[35px]"
                src="{{ $playlist->user->avatar_url }}"
                alt="{{ $playlist->user->username }} avatar"
            />
            <span>{{ $playlist->user->username }}</span>
        </a>
    </div>
</article>
