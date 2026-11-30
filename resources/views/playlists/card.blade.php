<article class="col-lg-6 col-xl-6 col-xxl-4" x-data="{ hover: false }">
    <div class="position-relative" @mouseover="hover = true" @mouseleave="hover = false">
        <a href="{{ $playlist->first_video->routeWithParams(['list' => $playlist->uuid]) }}">
            <div class="position-relative">
                <div class="card-stack position-absolute rounded-4 h-100"></div>
                <div class="position-relative z-2" style="position: inherit">
                    @if ($playlist->first_video)
                        <img
                            class="img-fluid rounded-4 w-100"
                            src="{{ $playlist->first_video->thumbnail_url }}"
                            alt="{{ $playlist->title }} Thumbnail"
                            style="width: 360px; height: 202px; object-fit: cover"
                        />
                    @else
                        <div
                            class="bg-secondary d-flex justify-content-center align-items-center text-white"
                            style="height: 202px"
                        >
                            <i class="fa-solid fa-image fa-2x"></i>
                        </div>
                    @endif
                    <small class="position-absolute bg-dark fw-bold d-flex align-items-center right-0 bottom-0 m-2 gap-2 rounded p-1 text-white">
                        <i class="fa-solid fa-list"></i>
                        <span>{{ trans_choice('videos', $playlist->videos_count) }}</span>
                    </small>
                </div>
                <div
                    x-show.important="hover"
                    style="inset: 0"
                    class="bg-dark position-absolute d-flex justify-content-center align-items-center bg-opacity-75 rounded-4 z-2"
                >
                    <div class="d-flex align-items-center gap-2 text-white">
                        <i class="fa-solid fa-play"></i>
                        <span class="text-uppercase">{{ __('Play All') }}</span>
                    </div>
                </div>
            </div>
            <span class="position-absolute tw:inset-0"></span>
        </a>
        <div class="d-flex mt-2">
            <div class="ml-2">
                <a
                    href="{{ $playlist->route }}"
                    class="fw-bolder text-decoration-none d-block position-relative text-break text-black"
                    title="{{ $playlist->title }}"
                >
                    {{ Str::limit($playlist->title, 69) }}
                </a>
                <div class="text-muted text-sm">{{ $playlist->created_at->diffForHumans() }}</div>
                <a
                    href="{{ $playlist->route }}"
                    class="fw-bolder text-decoration-none text-muted d-block position-relative mt-2 text-sm"
                    title="{{ $playlist->title }}"
                >
                    {{ __('View full playlist') }}
                </a>
            </div>
        </div>
    </div>
</article>
