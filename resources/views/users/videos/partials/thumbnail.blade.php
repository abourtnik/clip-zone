@if (($video->is_public || $video->user->is(Auth::user())) && ! $video->trashed())
    @if ($video->thumbnail)
        <img
            src="{{ $video->thumbnail_url }}"
            alt="{{ $video->title }} Thumbnail"
            style="width: 120px; height: 68px; object-fit: cover"
        />
    @else
        <div
            class="bg-secondary d-flex justify-content-center align-items-center text-white"
            style="width: 120px; height: 68px"
        >
            <i class="fa-solid fa-image fa-2x"></i>
        </div>
    @endif
@elseif ($video->is_banned)
    <div
        class="bg-secondary d-flex flex-column justify-content-center align-items-center gap-2 text-center text-white"
        style="width: 120px; height: 68px"
    >
        <small class="text-sm">{{ __('This video was banned') }}</small>
    </div>
@elseif ($video->trashed())
    <div
        class="bg-secondary d-flex flex-column justify-content-center align-items-center gap-2 text-center text-white"
        style="width: 120px; height: 68px"
    >
        <small class="text-sm">{{ __('This video was deleted') }}</small>
    </div>
@else
    <div
        class="bg-secondary d-flex flex-column justify-content-center align-items-center gap-2 text-center text-white"
        style="width: 120px; height: 68px"
    >
        <small class="text-sm">{{ __('This video is private') }}</small>
    </div>
@endif
