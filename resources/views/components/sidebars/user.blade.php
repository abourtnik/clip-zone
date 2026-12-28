<aside
    @class(['offcanvas-md offcanvas-start flex-shrink-0 d-md-flex flex-column overflow-y-auto overflow-x-hidden border-end tw:w-[260px] tw:[--bs-offcanvas-width:300px]!'])
    id="sidebar"
    data-bs-keyboard="false"
    data-bs-backdrop="true"
    data-bs-scroll="true"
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
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Close"></button>
        </div>
    </div>
    <div class="offcanvas-body d-flex flex-column p-0 flex-grow-1">
        <nav class="d-flex flex-column flex-grow-1 w-100 bg-white">
            <ul class="nav nav-pills flex-column mb-auto text-center">
                @foreach ($menu->groups() as $item)
                    <x-sidebars.item
                        route="{{ $item->url }}"
                        newTab="{{ $item->newTab }}"
                        style="height: 3rem"
                    >
                        <i style="width: 24px" class="fa-solid fa-{{ $item->icon }}"></i>
                        <span class="text-sm">{{ $item->title() }}</span>
                    </x-sidebars.item>
                @endforeach
            </ul>
            <ul class="nav nav-pills flex-column text-center">
                <li class="nav-item">
                    <a
                        @class(['nav-link hover-grey rounded-0 d-flex align-items-center gap-4 bg-primary bg-opacity-25 text-black py-3', 'fw-bold text-primary border-start border-5 border-primary' => URL::current() === route('profile.edit')])
                        href="{{ route('profile.edit') }}"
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
</aside>
