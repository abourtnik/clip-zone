@if (config('app.ads_enabled'))
    <div class="tw:w-full mb-3">
        <div class="mb-1 flex justify-between">
            <span class="tw:ml-1 tw:sm:ml-0 fw-bold text-sm text-black">{{ __('Ad') }}</span>
        </div>
        <div class="tw:flex tw:items-center tw:justify-center tw:bg-gray-300 tw:sm:border tw:sm:border-gray-500 tw:!min-h-[94px] tw:overflow-hidden">
            @if (app()->isProduction())
                <ins
                    class="adsbygoogle"
                    style="display: block; width: 100%; height: 100%"
                    data-ad-layout="in-article"
                    data-ad-format="fluid"
                    data-ad-client="ca-pub-3386885268137177"
                    data-ad-slot="9219560601"
                ></ins>
                <script>
                    (adsbygoogle = window.adsbygoogle || []).push({});
                </script>
            @else
                <span>{{ __('Ad here') }}</span>
            @endif
        </div>
    </div>
@endif
