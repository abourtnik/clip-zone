<nav
    @class(['navbar bg-white border border-start-0 px-2 sticky-top tw:h-14', 'navbar-expand-md' => $show_sidebar])
    x-data="{ search: false }"
>
    <div class="d-flex align-items-center justify-content-between gap-3 w-100" x-show.important="! search" x-cloak>
        <div @class(['gap-3 d-flex align-items-center justify-content-start', 'gap-md-0 justify-content-md-center' => $show_sidebar])>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#sidebar"
                aria-controls="sidebar"
                aria-label="Menu"
            >
                <span class="navbar-toggler-icon" style="width: 1.2em; height: 1.2em"></span>
            </button>
            <a
                @class(['navbar-brand text-danger fw-bold me-1', 'is-premium' => Auth::user()?->is_premium, 'show_sidebar' => $show_sidebar])
                href="{{ route('pages.home') }}"
            >
                {{ config('app.name') }}
                @if (Auth::user()?->is_premium)
                    <span class="text-warning">Premium</span>
                @endif
            </a>
        </div>
        <search-bar class="col-6 col-lg-5 d-none d-lg-block"></search-bar>
        <ul
            @class(['navbar-nav flex-row d-flex align-items-center', 'gap-1' => Auth::guest(), 'gap-4' => Auth::check()])
            href="{{ route('pages.home') }}"
        >
            <li class="nav-item d-block d-lg-none">
                <button @click="search = true" class="nav-link bg-transparent text-black">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </li>
            @auth
                <li class="nav-item align-items-center d-flex">
                    <button
                        class="btn btn-success btn-sm d-flex align-items-center gap-2"
                        data-bs-toggle="modal"
                        data-bs-target="#video_create"
                    >
                        <i class="fa-solid fa-upload"></i>
                        <span class="d-inline">{{ __('Upload') }}</span>
                    </button>
                </li>
                <li class="nav-item align-items-center">
                    <site-notifications count="{{ $unread_notifications }}" />
                </li>
                <li class="nav-item d-flex align-items-center">
                    <button
                        class="bg-transparent px-0"
                        role="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#account"
                    >
                        <img
                            width="40"
                            height="40"
                            class="rounded-circle border"
                            src="{{ auth()->user()->avatar_url }}"
                            alt="{{ auth()->user()->username }} avatar"
                        />
                    </button>
                </li>
            @else
                <li class="nav-item">
                    <a class="btn btn-sm text-primary bg-transparent" href="{{ route('login') }}">
                        {{ __('Sign In') }}
                    </a>
                </li>
                <li class="nav-item d-flex align-items-center">
                    <a
                        class="btn btn-sm btn-primary d-flex align-items-center gap-2"
                        href="{{ route('registration') }}"
                    >
                        {{ __('Register') }}
                    </a>
                </li>
            @endauth
        </ul>
    </div>
    <div class="d-flex w-100 gap-3 px-2" x-show.important="search" x-cloak>
        <button @click="search = false" class="nav-link d-flex align-items-center bg-transparent">
            <i class="fa-solid fa-arrow-left"></i>
        </button>
        <search-bar class="w-100" responsive="true"></search-bar>
    </div>
</nav>
