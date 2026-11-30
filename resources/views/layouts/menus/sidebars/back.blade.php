<div
    @class(['offcanvas offcanvas-start fixed overflow-auto show_sidebar'])
    id="responsive-sidebar"
    data-bs-keyboard="false"
    data-bs-backdrop="true"
    data-bs-scroll="true"
    aria-modal="true"
    role="dialog"
>
    <div class="offcanvas-header d-flex justify-content-between align-items-center d-md-none bg-light border py-2">
        <a href="{{ route('pages.home') }}" class="offcanvas-title h5 text-danger fw-bold text-decoration-none">
            {{ config('app.name') }}
        </a>
        <div class="d-flex align-items-center gap-2">
            <button
                class="btn btn-success btn-sm d-flex align-items-center gap-2"
                data-bs-toggle="modal"
                data-bs-target="#video_create"
            >
                <i class="fa-solid fa-upload"></i>
                <span>{{ __('Upload') }}</span>
            </button>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>
    <div class="offcanvas-body px-0 pt-0 pb-0">
        <nav class="flex-column d-flex h-100 flex-shrink-0 overflow-auto bg-white">
            <ul class="nav nav-pills flex-column mb-auto text-center">
                @foreach (config('menu.'.$type) as $menu)
                    <x-sidebar-item
                        route="{{ route($menu['route']) }}"
                        newTab="{{ $menu['new_tab'] ?? false }}"
                        style="height: 3rem"
                    >
                        <i style="width: 24px" class="fa-solid fa-{{ $menu['icon'] }}"></i>
                        <span class="text-sm">{{ __($menu['title']) }}</span>
                    </x-sidebar-item>
                @endforeach
            </ul>
            <ul class="nav nav-pills flex-column text-center">
                <li class="nav-item">
                    <a
                        @class(['nav-link hover-grey rounded-0 d-flex align-items-center gap-4 bg-primary bg-opacity-25 text-black py-3', 'fw-bold text-primary border-start border-5 border-primary' => URL::current() === route('user.edit')])
                        href="{{ route('user.edit') }}"
                        aria-current="page"
                    >
                        <img
                            style="width: 40px"
                            class="rounded-circle"
                            src="{{ auth()->user()->avatar_url }}"
                            alt="{{ auth()->user()->username }} avatar"
                        />
                        <div class="d-flex flex-column gap-2 text-start">
                            <span class="fw-bold text-sm">{{ auth()->user()->username }}</span>
                            @if (auth()->user()->is_premium)
                                <div class="badge bg-warning">
                                    <i class="fa-solid fa-star"></i>
                                    <span>{{ __('Premium account') }}</span>
                                </div>
                            @else
                                <div class="badge bg-secondary">{{ __('Standard account') }}</div>
                            @endif
                        </div>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</div>
