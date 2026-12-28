<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8" />
    <title>@yield('title')| {{ config('app.name') }}</title>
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

    {{ $scripts ?? '' }}

    @vite(['resources/js/app.ts'])
</head>
<body class="d-flex flex-column overflow-hidden tw:h-dvh">
    @include('layouts.partials.header')
    <div class="d-flex tw:flex-1 tw:min-h-0">
        {{ $sidebar ?? '' }}
        <main {{ $attributes->class('flex-grow-1 p-0 tw:min-w-0 overflow-y-auto tw:bg-gray-100 tw:dark:bg-dark-50!')}}>
            {{ $slot }}
            @yield('content')
        </main>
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
        @includeWhen(Auth::check(), 'layouts.partials.account')
    </div>
    <script type="text/javascript">
        window.USER = @json(Auth::user()?->json);
        window.LANG = @json(app()->getLocale());
        @if (Auth::check())
            document.addEventListener("DOMContentLoaded", function(event) {
                window.PRIVATE_CHANNEL = window.Echo.private(`App.Models.User.${window.USER.id}`);
            });
        @endif
    </script>
    @stack('scripts')
</body>
</html>
