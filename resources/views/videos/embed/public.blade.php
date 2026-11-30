@use(App\Models\Video)

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <title>{{ $video->title }} | {{ config('app.name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="{{ Str::limit($video->description, 155) }}" />
    <meta name="language" content="{{ str_replace('_', '-', app()->getLocale()) }}" />
    <meta name="copyright" content="{{ config('app.url') }}" />
    <meta name="author" content="Anton Bourtnik" />

    <meta name="theme-color" content="#FF6174" />
    <meta name="msapplication-navbutton-color" content="#FF6174" />
    <meta name="apple-mobile-web-app-status-bar-style" content="#FF6174" />

    <meta property="og:site_name" content="{{ config('app.name') }}" />
    <meta property="og:url" content="{{ url()->full() }}" />
    <meta property="og:title" content="{{ $video->title }} - {{ config('app.name') }}" />
    <meta property="og:description" content="{{ Str::limit($video->description, 155) }}" />
    <meta property="og:image" content="{{ asset('images/logo.png') }}" />
    <meta property="og:language" content="{{ str_replace('_', '-', app()->getLocale()) }}" />

    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('/images/icons/apple-touch-icon.png') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('/images/icons/favicon-32x32.png') }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('/images/icons/favicon-16x16.png') }}" />

    <meta name="robots" content="noindex" />

    <style>
        #background {
            background-image: url({{$video->thumbnail_url}});
            background-position: center center;
            background-size: cover;
            background-repeat: no-repeat;
        }
    </style>
    @vite(['resources/js/app.ts'])
</head>
<body class="h-100 w-100" x-data="{ player: true, share: false, title: true }">
    <div
        id="player"
        class="position-relative h-100 w-100"
        @mouseover="title = true"
        @mouseleave="! document.getElementById('video').paused ? (title = false) : null"
    >
        <div id="background" class="h-100 w-100" x-show.important="player"></div>
        <div class="position-absolute bg-dark bg-opacity-25 top-0 right-0 h-100 w-100"></div>
        <button
            class="position-absolute translate-middle text-decoration-none start-50 top-50 bg-transparent"
            @click="player = false"
            x-show.important="! share && player"
        >
            <i class="fa-solid fa-play-circle fa-4x text-white"></i>
        </button>
        <div
            class="position-absolute d-flex justify-content-between align-items-center top-0 z-1 w-100 p-3"
            x-show.important="! share && title"
        >
            <div class="d-flex align-items-center gap-2">
                <a href="{{ $video->user->route }}" class="text-decoration-none">
                    <img
                        class="rounded-circle"
                        src="{{ $video->user->avatar_url }}"
                        alt="{{ $video->user->username }} avatar"
                        style="width: 48px; height: 48px"
                    />
                </a>
                <a href="{{ $video->route }}" class="text-decoration-none text-white"> {{ $video->title }} </a>
            </div>
            <div>
                <button
                    class="d-flex flex-column align-items-center text-decoration-none gap-1 bg-transparent text-white"
                    @click="share = true"
                >
                    <i class="fa-solid fa-share"></i>
                    <span>Share</span>
                </button>
            </div>
        </div>
        <div class="ratio ratio-16x9 h-100 w-100" x-show.important="! player">
            <video
                id="video"
                :controls="! share"
                class="w-100 rounded border border-1"
                controlsList="nodownload"
                oncontextmenu="return false;"
                :autoplay="! player"
            >
                <source src="{{ $video->file_url }}" type="{{ Video::MIMETYPE }}" />
            </video>
        </div>
        <a
            href="{{ $video->route }}"
            class="position-absolute bg-dark bg-opacity-75 text-decoration-none bottom-0 mb-2 p-2 text-white"
            x-show.important="player"
        >
            Watch on {{ config('app.name') }}
        </a>
    </div>
    <div
        x-show.important="share"
        class="position-absolute bg-dark bg-opacity-75 d-flex align-items-center justify-content-center top-0 right-0 h-100 w-100"
    >
        <button class="bg-transparent" @click="share = false">
            <i class="fa-solid fa-xmark position-absolute top-0 left-95 mt-3 text-white"></i>
        </button>
        <div class="z-1 text-center text-white">
            <p class="fs-5">Share</p>
            <a href="{{ $video->route }}" class="fs-5 text-decoration-none text-white">{{ $video->route }}</a>
            <div class="d-flex justify-content-center mt-3 flex-wrap" style="row-gap: 1rem !important">
                <a
                    target="_blank"
                    href="https://www.facebook.com/share.php?u={{ $video->route }}"
                    class="fa-stack fa-2x"
                    style="font-size: 1.6em"
                >
                    <i class="fa fa-circle fa-stack-2x" style="color: #3a5997"></i>
                    <i class="fa-brands fa-facebook fa-stack-1x fa-inverse"></i>
                </a>
                <a
                    target="_blank"
                    href="https://api.whatsapp.com/send/?text={{ $video->route }}&type=custom_url&app_absent=0"
                    class="fa-stack fa-2x"
                    style="font-size: 1.6em"
                >
                    <i class="fa fa-circle fa-stack-2x" style="color: #22d365"></i>
                    <i class="fa-brands fa-whatsapp fa-stack-1x fa-inverse"></i>
                </a>
                <a
                    target="_blank"
                    href="https://twitter.com/share?text={{ $video->title }}&url={{ $video->route }}"
                    class="fa-stack fa-2x"
                    style="font-size: 1.6em"
                >
                    <i class="fa fa-circle fa-stack-2x" style="color: #1ea1f1"></i>
                    <i class="fa-brands fa-twitter fa-stack-1x fa-inverse"></i>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
