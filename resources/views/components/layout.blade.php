<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light" class="h-100 w-100">
<head>
    <meta charset="utf-8" />
    <title>
        @yield('title')
        | {{ config('app.name') }}
    </title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="@yield('description')" />
    <meta name="language" content="{{ str_replace('_', '-', app()->getLocale()) }}" />
    <meta name="copyright" content="{{ config('app.url') }}" />
    <meta name="author" content="Anton Bourtnik" />

    <meta name="theme-color" content="#FFFFFF" />
    <meta name="msapplication-navbutton-color" content="#FFFFFF" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />

    <meta property="og:site_name" content="{{ config('app.name') }}" />
    <meta property="og:url" content="{{ url()->full() }}" />
    <meta property="og:title" content="@yield('title') - {{ config('app.name') }}" />
    <meta property="og:description" content="@yield('description')" />
    <meta property="og:image" content="@yield('image', asset('images/logo.png'))" />
    <meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}" />

    <link rel="icon" href="{{ asset('/icons/favicon.ico') }}" sizes="any" />
    <link rel="apple-touch-icon" href="{{ asset('/icons/apple-touch-icon.png') }}" />
    <link rel="manifest" href="{{ asset('manifest.json') }}" />
    <link rel="canonical" href="{{ url()->current() }}" />

    <meta name="6a97888e-site-verification" content="68466a6358199969628f81803ad837e4" />

    <meta name="csrf-token" content="{{ csrf_token() }}" />

    @if ($showStatistics)
        <script
            defer
            src="https://cloud.umami.is/script.js"
            data-website-id="ac30e175-0d0d-40bb-b6bb-cb20c56b856a"
        ></script>
    @endif

    @if ($showAds)
        <script
            async
            src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3386885268137177"
            crossorigin="anonymous"
        ></script>
    @endif

    @vite(['resources/js/app.ts'])
</head>
<body class="tw:bg-gray-100! tw:dark:bg-dark-50! h-100 w-100">
    <main class="position-relative h-100 overflow-auto">
        @include('layouts.menus.header')
        <div class="d-flex">
            @include('layouts.menus.sidebars.'.$sidebar, ['type' => $type])
            <div id="main-container" class="container-fluid my-3 @yield('class')" style="@yield('style')">
                {{ $slot }}
                @yield('content')
            </div>
        </div>
        <div class="toast-container position-fixed end-0 pe-4" style="top: 68px">
            <div
                id="toast"
                class="toast align-items-center bg-danger text-white"
                role="alert"
                aria-live="assertive"
                aria-atomic="true"
                data-bs-autohide="true"
                data-bs-delay="10000"
            >
                <div class="d-flex align-items-center justify-content-between mr-2">
                    <div class="toast-body d-flex align-items-center gap-3">
                        <div class="rounded-4 bg-danger px-2 py-1 text-white">
                            <i class="fa-2x fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <strong id="toast-message" class="text-break"></strong>
                    </div>
                    <button
                        type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="toast"
                        aria-label="Close"
                    ></button>
                </div>
            </div>
        </div>
        @includeWhen(Auth::check(), 'users.videos.modals.upload')
        @includeWhen(Auth::check(), 'layouts.menus.account')
    </main>
    <script type="text/javascript">
        window.USER = {!! Auth::check() ? Auth::user()->json  : 'null' !!};
        window.LANG = '{{app()->getLocale()}}';

        @if (Auth::check())
            document.addEventListener("DOMContentLoaded", function(event) {
                window.PRIVATE_CHANNEL = window.Echo.private(`App.Models.User.${window.USER.id}`);
            });
        @endif
    </script>
    @stack('scripts')
</body>
</html>
