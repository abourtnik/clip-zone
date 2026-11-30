<x-layout sidebar="front">
    <div class="h-full">
        <div class="row align-items-center h-75">
            <div class="col-sm-10 offset-sm-1 bg-light col-12 border border-1">
                <div class="row">
                    <div class="d-none d-xl-flex flex-column border-end d-flex justify-content-center align-items-center col-6 border-gray-200 bg-white px-0">
                        <img
                            class="img-fluid"
                            src="{{ asset('images/errors') }}/@yield('code').jpg"
                            alt="@yield('code') image"
                        />
                    </div>
                    <div class="col-xl-6 col-12 my-auto p-5 text-center">
                        <h1>@yield('message')</h1>
                        <div class="text-muted my-4">
                            @yield('text')
                        </div>
                        <a
                            class="btn btn-primary rounded-5 text-uppercase"
                            href="{{ route('pages.home') }}"
                        >{{ __('Go home') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
