@use('App\Models\Video')

@extends('layouts.default')

@section('title', $video->title)
@section('description', Str::limit($video->description, 155))
@section('image', $video->thumbnail_url ?? '')

@section('class', 'mt-0 mt-lg-3 ms-0')

@section('content')
    <div class="row">
        <div class="col-lg-8 col-xl-8 col-xxl-9 px-lg-3 px-0">
            <div class="ratio ratio-16x9">
                @if ($video->is_failed)
                    <div class="tw:bg-gray-300 tw:dark:bg-dark-300 border-light d-flex justify-content-center align-items-center border">
                        <div class="text-center">
                            <div class="text-danger fw-bold mb-2">{{ __('The processing of your video failed.') }}</div>
                            <div class="text-muted">
                                {{ __('Try to re-upload your file, if the problem persist please contact your support..') }}
                                <hr />
                                <a
                                    target="_blank"
                                    href="/contact"
                                    class="btn btn-primary btn-sm"
                                >{{ __('Contact support') }}</a>
                            </div>
                        </div>
                    </div>
                @elseif ($video->is_uploading)
                    <div class="tw:bg-gray-300 tw:dark:bg-dark-300 border-light d-flex justify-content-center align-items-center border">
                        <div class="text-center">
                            <div class="mb-2">{{ __('Your video is processing') }} ...</div>
                            <div class="text-muted text-sm">
                                {{ __('You will receive a notification once the processing is complete.') }}
                            </div>
                        </div>
                    </div>
                @else
                    <video-player video_uuid="{{ $video->uuid }}" next_video="{{ $nextVideo?->route }}" />
                @endif
            </div>
            <div class="px-lg-0 px-3">
                <div class="d-flex align-items-center mt-3 flex-wrap gap-3">
                    @if ($video->is_scheduled)
                        <div class="d-flex alert alert-warning align-items-center mb-0 gap-2 px-2 py-1">
                            <i class="fa-solid fa-clock"></i>
                            <strong>{{ __('Scheduled') }} - {{ $video->scheduled_at->translatedFormat('d M Y H:i') }}</strong>
                        </div>
                    @elseif ($video->is_banned)
                        <div class="d-flex alert alert-danger align-items-center mb-0 gap-2 px-2 py-1">
                            <i class="fa-solid fa-cancel"></i>
                            <strong>{{ __('Banned') }}</strong>
                        </div>
                    @elseif ($video->is_private)
                        <div class="d-flex alert alert-danger align-items-center mb-0 gap-2 px-2 py-1">
                            <i class="fa-solid fa-lock"></i>
                            <strong>{{ __('Private') }}</strong>
                        </div>
                    @elseif ($video->is_unlisted)
                        <div class="d-flex alert alert-secondary align-items-center mb-0 gap-2 px-2 py-1">
                            <i class="fa-solid fa-eye-slash"></i>
                            <strong>{{ __('Unlisted') }}</strong>
                        </div>
                    @elseif ($video->is_draft)
                        <div class="d-flex alert alert-secondary align-items-center mb-0 gap-2 px-2 py-1">
                            <i class="fa-solid fa-file"></i>
                            <strong>{{ __('Draft') }}</strong>
                        </div>
                    @endif
                    <h1 class="h5 text-break mb-0">{{ $video->title }}</h1>
                </div>
                <div class="d-flex flex-column flex-xxl-row justify-content-between align-items-start align-items-xxl-center mt-3 gap-3">
                    <div class="text-muted">
                        {{ trans_choice('views', $video->views) }} • {{ $video->date->translatedFormat('d F Y') }}
                    </div>
                    @auth
                        <div class="d-flex align-items-center col-sm-auto col-12 gap-2 overflow-auto">
                            <interaction-buttons
                                model="{{ get_class($video) }}"
                                target="{{ $video->id }}"
                                likes="{{ $video->likes_count }}"
                                dislikes="{{ $video->dislikes_count }}"
                                liked="{{ $video->liked_by_auth_user }}"
                                disliked="{{ $video->disliked_by_auth_user }}"
                                show-count="{{ !$video->show_likes }}"
                            >
                            </interaction-buttons>
                            @if ($video->is_public)
                                <button
                                    class="btn tw:btn-secondary rounded-4 btn-sm flex-shrink-0 px-3"
                                    title="Share video"
                                    data-bs-toggle="modal"
                                    data-bs-target="#share"
                                    data-url="{{ $video->route }}"
                                >
                                    <i class="fa-solid fa-share"></i>&nbsp; {{ __('Share') }}
                                </button>
                            @endif
                            @if ($video->is_uploaded)
                                @can('download', $video)
                                    <a
                                        download="{{ $video->slug }}"
                                        href="{{ route('video.download', $video) }}"
                                        class="btn tw:btn-secondary rounded-4 btn-sm flex-shrink-0 px-3"
                                        title="Download video"
                                    >
                                        <i class="fa-solid fa-download"></i>&nbsp; {{ __('Download') }}
                                    </a>
                                @else
                                    <button
                                        type="button"
                                        tabindex="0"
                                        class="btn tw:btn-secondary rounded-4 btn-sm flex-shrink-0 px-3"
                                        title="Download video"
                                        data-bs-toggle="popover"
                                        data-bs-placement="right"
                                        data-bs-title="{{ __('Want to download this video ?') }}"
                                        data-bs-trigger="focus"
                                        data-bs-html="true"
                                        data-bs-content="{{ __('Upgrade to Premium for download videos.') }}<hr><a href='/premium' class='btn btn-warning btn-sm text-white fw-bold'><i class='fa-solid fa-star'></i>&nbsp;{{ __('Upgrade to Premium') }}</a>"
                                    >
                                        <i class="fa-solid fa-download"></i>&nbsp; {{ __('Download') }}
                                    </button>
                                @endcan
                            @endif
                            <save-video class="flex-shrink-0" video="{{ $video->id }}"></save-video>
                            @can('report', $video)
                                <report-button
                                    button-class="btn btn-sm tw:btn-secondary rounded-4 px-3 flex-shrink-0"
                                    reported-class="rounded-4 d-flex align-items-center alert alert-secondary px-3 py-1 gap-2 mb-0 text-sm"
                                    id="{{ $video->id }}"
                                    type="video"
                                ></report-button>
                            @else
                                @if ($video->reportByAuthUser)
                                    <div class="rounded-4 d-flex align-items-center alert alert-secondary mb-0 flex-shrink-0 gap-2 px-3 py-1 text-sm">
                                        <i class="fa-regular fa-flag"></i>
                                        <span>{{ __('Reported :date', ['date' => $video->reportByAuthUser->created_at->diffForHumans()]) }}</span>
                                    </div>
                                @endif
                            @endcan
                        </div>
                    @else
                        <div class="d-flex col-sm-auto col-12 gap-2 overflow-auto">
                            <div class="d-flex justify-content-between tw:bg-gray-200! tw:dark:bg-dark-200! rounded-4">
                                <button
                                    type="button"
                                    tabindex="0"
                                    class="btn btn-sm tw:btn-secondary rounded-5 rounded-end border border-0 px-3 text-black"
                                    data-bs-toggle="popover"
                                    data-bs-placement="left"
                                    data-bs-title="{{ __('Like this video ?') }}"
                                    data-bs-trigger="focus"
                                    data-bs-html="true"
                                    data-bs-content="{{ __('Sign in to make your opinion count.') }}<hr><a href='/login' class='btn btn-primary btn-sm'>{{ __('Sign In') }}</a>"
                                >
                                    <div class="d-flex align-items-center gap-1">
                                        <i class="fa-regular fa-thumbs-up"></i>
                                        @if ($video->show_likes && $video->likes_count)
                                        <span class="ml-1">@abbreviate($video->likes_count)</span>
                                        @endif
                                    </div>
                                </button>
                                <div class="vr my-auto h-75"></div>
                                <button
                                    type="button"
                                    tabindex="0"
                                    class="btn btn-sm tw:btn-secondary rounded-5 rounded-start border border-0 px-3 text-black"
                                    data-bs-toggle="popover"
                                    data-bs-placement="right"
                                    data-bs-title="{{ __('Don\'t like this video ?') }}"
                                    data-bs-trigger="focus"
                                    data-bs-html="true"
                                    data-bs-content="{{ __('Sign in to make your opinion count.') }}<hr><a href='/login' class='btn btn-primary btn-sm'>{{ __('Sign In') }}</a>"
                                >
                                    <div class="d-flex align-items-center gap-1">
                                        <i class="fa-regular fa-thumbs-down"></i>
                                        @if ($video->show_likes && $video->dislikes_count)
                                        <span class="ml-1">@abbreviate($video->dislikes_count)</span>
                                        @endif
                                    </div>
                                </button>
                            </div>
                            <button
                                class="btn tw:btn-secondary rounded-4 btn-sm flex-shrink-0 px-3"
                                title="Share video"
                                data-bs-toggle="modal"
                                data-bs-target="#share"
                                data-url="{{ $video->route }}"
                            >
                                <i class="fa-solid fa-share"></i>&nbsp; {{ __('Share') }}
                            </button>
                            <button
                                type="button"
                                tabindex="0"
                                class="btn tw:btn-secondary rounded-4 btn-sm flex-shrink-0 px-3"
                                data-bs-toggle="popover"
                                data-bs-placement="right"
                                data-bs-title="{{ __('Need to report this video ?') }}"
                                data-bs-trigger="focus"
                                data-bs-html="true"
                                data-bs-content="{{ __('Sign in to report inappropriate content.') }}<hr><a href='/login' class='btn btn-primary btn-sm'>{{ __('Sign In') }}</a>"
                            >
                                <i class="fa-regular fa-flag"></i>&nbsp; {{ __('Report') }}
                            </button>
                        </div>
                    @endauth
                </div>
                <hr />
                <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                    <div class="d-flex gap-3">
                        <a href="{{ $video->user->route }}">
                            <img
                                class="rounded-circle"
                                src="{{ $video->user->avatar_url }}"
                                alt="{{ $video->user->username }} avatar"
                                style="width: 48px; height: 48px"
                            />
                        </a>
                        <div class="d-flex flex-column">
                            <a
                                href="{{ $video->user->route }}"
                                class="text-decoration-none fw-bold"
                            >{{ $video->user->username }}</a>
                            @if ($video->user->show_subscribers)
                                <small class="text-muted d-block">{{ trans_choice('subscribers', $video->user->subscribers_count) }}</small>
                            @endif
                        </div>
                    </div>
                    <div>
                        @if (Auth::guest())
                            <button
                                tabindex="0"
                                type="button"
                                class="btn tw:btn-primary rounded-4 px-3"
                                data-bs-toggle="popover"
                                data-bs-placement="right"
                                data-bs-title="{{ __('Want to subscribe to this channel ?') }}"
                                data-bs-trigger="focus"
                                data-bs-html="true"
                                data-bs-content="{{ __('Sign in to subscribe to this channel.') }}<hr><a href='/login' class='btn btn-primary btn-sm'>{{ __('Sign In') }}</a>"
                            >
                                <span class="text-sm">{{ __('Subscribe') }}</span>
                            </button>
                        @elseif (auth()->user()->isNot($video->user))
                            <subscribe-button
                                @if (! Auth()->user()->isSubscribeTo($video->user)) is-subscribe @endif
                                user="{{ $video->user->id }}"
                            ></subscribe-button>
                        @endif
                    </div>
                </div>
                @if ($video->description && $video->description_is_long)
                    <div
                        class="card pointer-event my-4"
                        style="cursor: pointer"
                        x-data="{ open: false }"
                        @click="open = ! open"
                    >
                        <div class="card-body">
                            <template x-if="open">
                                <p>{!! nl2br($video->parsed_description) !!}</p>
                            </template>
                            <template x-if="! open">
                                <p>{!! nl2br($video->short_description) !!}</p>
                            </template>
                            <div
                                class="text-primary fw-bold mt-1"
                                x-text="open ? '{{ __('Show less') }}' : '{{ __('Show more') }}'"
                            ></div>
                        </div>
                    </div>
                @elseif ($video->description)
                    <div class="card my-4">
                        <div class="card-body">{!! nl2br($video->parsed_description) !!}</div>
                    </div>
                @else
                    <div class="card my-4">
                        <div class="card-body">
                            <div class="text-muted mb-0">{{ __('No description provided') }}</div>
                        </div>
                    </div>
                @endif
                @if ($video->is_ai || $video->category || $video->language)
                    <div class="d-flex align-items-center gap-2">
                        @if ($video->is_ai)
                            <div class="d-flex alert alert-warning align-items-center mb-0 gap-2 px-2 py-1">
                                <strong>{{ __('AI-generated video') }}</strong>
                            </div>
                        @endif
                        @if ($video->category)
                            <a
                                href="{{ $video->category->route }}"
                                class="d-flex alert alert-info align-items-center text-decoration-none mb-0 gap-2 px-2 py-1"
                            >
                                <i class="fa-solid fa-{{ $video->category->icon }}"></i>
                                <strong>{{ __($video->category->title) }}</strong>
                            </a>
                        @endif
                        @if ($video->language)
                            <div class="d-flex alert alert-info align-items-center mb-0 gap-2 px-2 py-1">
                                <i class="fa-solid fa-language"></i>
                                <strong>{{ $video->language_name }}</strong>
                            </div>
                        @endif
                    </div>
                @endif
                <hr class="d-none d-lg-block mt-4" />
                @if ($video->allow_comments)
                    <div class="d-none d-lg-block" id="comments_area"></div>
                    <div class="d-block d-lg-none card my-4">
                        <div
                            class="d-flex align-items-center justify-content-between card-body"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#comments-offcanvas"
                        >
                            <span>{{ __('Comments') }} • {{ $video->comments_count }}</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </div>
                        <div
                            class="offcanvas offcanvas-bottom"
                            tabindex="-1"
                            id="comments-offcanvas"
                            style="min-height: 650px"
                        >
                            <div class="offcanvas-header bg-light d-flex justify-content-between align-items-center border">
                                <h5 class="offcanvas-title">{{ __('Comments') }}</h5>
                                <button
                                    type="button"
                                    class="btn-close"
                                    data-bs-dismiss="offcanvas"
                                    aria-label="Close"
                                ></button>
                            </div>
                            <div id="offcanvas-body" class="offcanvas-body tw:bg-gray-50"></div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-primary my-lg-0 my-4 text-center">
                        <strong>{{ __('Comments are turned off') }}</strong>
                    </div>
                @endif
            </div>
        </div>
        <hr class="d-block d-lg-none" />
        <div class="col-lg-4 col-xl-4 col-xxl-3 px-sm-3 px-lg-2 px-0">
            @if ($nextVideo)
                <div class="d-flex align-items-center justify-content-between px-sm-0 flex-wrap gap-2 px-2">
                    <a
                        href="{{ $nextVideo->route }}"
                        class="btn btn-sm btn-primary d-flex align-items-center justify-content-center gap-2"
                    >
                        <i class="fa-solid fa-forward-step"></i>
                        <span>{{ __('Next Video') }}</span>
                    </a>
                    <autoplay-switch />
                </div>
                <hr />
            @endif
            @if ($playlist && $playlistVideos->isNotEmpty())
                <div x-data="{ open: window.innerWidth > 992 }" class="mx-sm-0 mx-2">
                    <div class="card card-body px-0 pb-0" x-show="open" style="max-height: 620px">
                        <div class="d-flex justify-content-between w-100 px-3">
                            <div class="d-flex flex-column align-items-start w-90 gap-1">
                                <a
                                    href="{{ $playlist->route }}"
                                    class="fw-bold fs-5 text-decoration-none text-black"
                                >{{ $playlist->title }}</a>
                                <div class="d-flex align-items-center gap-1">
                                    <a
                                        href="{{ $playlist->user->route }}"
                                        class="text-decoration-none text-sm text-black"
                                    >{{ $playlist->user->username }}</a>
                                    <span>•</span>
                                    <span class="text-muted text-sm">{{ $currentIndex + 1 }}/{{ $playlist->videos_count }}</span>
                                </div>
                            </div>
                            <button type="button" class="btn-close" aria-label="Close" @click="open = false"></button>
                        </div>
                        <hr class="mb-0" />
                        <div class="overflow-y-auto">
                            @foreach ($playlistVideos as $index => $playlistVideo)
                                @if ($playlistVideo->user->is(Auth::user()) || $playlistVideo->is_public)
                                    <article @class(['px-2 py-2 hover-primary playlist_video', 'selected' => $playlistVideo->is($video)])>
                                        <a
                                            href="{{ $playlistVideo->routeWithParams(['list' => $playlist->uuid]) }}"
                                            class="d-flex flex-column flex-sm-row text-decoration-none gap-2 text-black"
                                        >
                                            <div class="d-flex align-items-center gap-3">
                                                @if ($playlistVideo->is($video))
                                                    <i class="fa-solid fa-play text-muted text-sm"></i>
                                                @else
                                                    <small class="text-muted">{{ $index + 1 }}</small>
                                                @endif
                                                <div class="position-relative">
                                                    <image-loaded
                                                        source="{{ $playlistVideo->thumbnail_url }}"
                                                        title="{{ $playlistVideo->title }}"
                                                        class="rounded"
                                                    />
                                                    <small
                                                        class="position-absolute bg-dark fw-bold right-0 bottom-0 m-1 rounded p-1 text-white"
                                                        style="font-size: 0.7rem"
                                                    >
                                                        {{ $playlistVideo->duration }}
                                                    </small>
                                                </div>
                                            </div>
                                            <div class="text-sm-start text-center">
                                                <h6
                                                    class="fw-bold text-break mb-1 overflow-hidden text-sm"
                                                    title="{{ $playlistVideo->title }}"
                                                >
                                                    {{ Str::limit($playlistVideo->title, 50) }}
                                                </h6>
                                                <small
                                                    class="text-muted text-sm"
                                                    title="{{ $playlistVideo->user->username }}"
                                                >
                                                    {{ $playlistVideo->user->username }}
                                                </small>
                                            </div>
                                        </a>
                                    </article>
                                @else
                                    <article class="d-flex align-items-center w-100 gap-3 px-2 py-2">
                                        <small class="text-muted">{{ $index + 1 }}</small>
                                        <div
                                            class="bg-secondary d-flex flex-column justify-content-center align-items-center w-100 gap-2 text-white"
                                            style="height: 100px"
                                        >
                                            <i class="fa-solid fa-lock fa-1x"></i>
                                            <div class="text-center text-sm">
                                                <div class="fw-bold text-sm">This video is private</div>
                                                <div class="text-sm">
                                                    The author update this video status to private
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <div
                        class="card card-body tw:bg-gray-200! tw:dark:bg-dark-200! cursor-pointer"
                        x-show="! open"
                        @click="open = true"
                    >
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex flex-column w-95 gap-1">
                                @if ($nextVideo)
                                    <div><span class="fw-bold">{{ __('Next') }} :</span> {{ $nextVideo->title }}</div>
                                @endif
                                <small class="text-sm"
                                    >{{ Str::limit($playlist->title, 45) }} •
                                    <span class="text-muted text-sm"
                                        >{{ $currentIndex + 1 }}/{{ $playlist->videos_count }}</span
                                    ></small>
                            </div>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                    </div>
                </div>
                <hr />
            @endif
            <div class="px-0 pt-0">
                <x-ad />
                @each('videos.card-secondary', $videos, 'video')
            </div>
        </div>
    </div>
    @include('modals.share')
@endsection

@pushIf($video->allow_comments, 'scripts')
    <script>
        const observer = new IntersectionObserver((entries) => {
            for (const entry of entries) {
                if (entry.isIntersecting) {
                    document.getElementById('comments_area').innerHTML = "<comments-area video='{{$video->uuid}}' default-sort='{{$video->default_comments_sort}}' />";
                    observer.unobserve(entry.target);
                }
            }
        });

        observer.observe(document.getElementById('comments_area'));

        const commentsOffcanvas = document.getElementById('comments-offcanvas');
        let opened = false;
        commentsOffcanvas.addEventListener('show.bs.offcanvas', (event) => {
            if (!opened) {
                document.getElementById('offcanvas-body').innerHTML = "<comments-area video='{{$video->uuid}}' default-sort='{{$video->default_comments_sort}}' />";
            }
            opened = true;
        });
    </script>
@endPushIf

@pushIf($video->is_uploaded, 'scripts')
    <script>
        // TimeCode

        function time(timecode) {
            const video = document.querySelector('video');

            video.currentTime = timecode;
            video.play();

            video.scrollIntoView({
                behavior: 'smooth',
                block: 'center',
                inline: 'center',
            });
        }
    </script>
@endPushIf
