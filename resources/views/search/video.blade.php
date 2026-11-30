<article class="d-flex flex-column flex-sm-row position-relative card mb-3">
    <a href="{{ $video->route }}" class="col-sm-6 col-lg-5 col-xl-4 col-12">
        <div class="position-relative h-100">
            <image-loaded
                source="{{ $video->thumbnail_url }}"
                title="{{ $video->title }}"
                class="img-fluid tw:w-[200px] tw:object-cover h-100 w-100"
            ></image-loaded>
            <small class="position-absolute bg-dark right-0 bottom-0 p-1 text-white"> {{ $video->duration }} </small>
        </div>
        <span class="position-absolute tw:inset-0"></span>
    </a>
    <div class="col-sm-6 col-lg-7 col-xl-8 col-12 p-3">
        <h6 class="mb-1">{!! $video->formatted_title !!}</h6>
        <small class="text-muted">{{ trans_choice('views', $video->views) }} • {{ $video->published_at->diffForHumans() }}</small>
        <a
            href="{{ $video->user->route }}"
            class="d-flex align-items-center text-muted position-relative text-decoration-none my-3 gap-2 text-sm"
        >
            <img
                class="rounded-circle img-fluid tw:w-[35px]"
                src="{{ $video->user->avatar_url }}"
                alt="{{ $video->user->username }} avatar"
            />
            <span>{!! $video->formatted_user !!}</span>
        </a>
        <small class="text-muted">{!! $video->formatted_description !!}</small>
    </div>
</article>
