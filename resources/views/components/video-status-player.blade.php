@use('App\Models\Video')

<div
    class="ratio ratio-16x9 card-img-top border-bottom"
    x-data="{ state: @js($state), url: @js($videoUrl)}"
    @uploaded.window="state = 'finalizing'"
    @failed.window="state = 'failed'"
    @ready.window="url = $event.detail.url;state = 'ready'"
>
    <template x-if="state === 'processing'">
        <div class="bg-light-dark d-flex justify-content-center align-items-center">
            <div class="px-2 text-center">
                <div class="mb-2">{{ __('Your video is processing ...') }}</div>
                <div class="text-muted text-sm">
                    {{ __('You will receive a notification once the processing is complete') }}
                </div>
            </div>
        </div>
    </template>
    <template x-if="state === 'finalizing'">
        <div class="bg-light-dark d-flex justify-content-center align-items-center">
            <div class="text-center">
                <div class="fw-bold text-danger mb-4">
                    {{ __('Your video is almost ready ...') }}
                </div>
                <div class="spinner-border text-danger" role="status">
                    <span class="visually-hidden">{{ __('Loading...') }}</span>
                </div>
            </div>
        </div>
    </template>
    <template x-if="state === 'failed'">
        <div class="bg-danger-subtle d-flex justify-content-center align-items-center">
            <div class="px-2 text-center">
                <div class="mb-2 text-danger-emphasis fw-bold">{{ __('The processing of your video failed.') }}</div>
                <div class="text-danger-emphasis text-sm">
                    {{ __('Try to re-upload your file, if the problem persist please contact your support..') }}
                </div>
            </div>
        </div>
    </template>
    <template x-if="state === 'ready'">
        <video
            poster="{{ $video->thumbnail_url }}"
            controls
            class="tw:rounded-t-md w-100"
            controlsList="nodownload"
            onloadstart="this.volume = 0.5"
        >
            <source x-bind:src="url" type="{{ Video::MIMETYPE }}" />
        </video>
    </template>
    <span class="hidden" id="video_id">{{$video->id}}</span>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function (event) {
            window.Echo.private('videos.{{ $video->uuid }}')
                .listen('.video.uploaded', (data) => {
                    window.dispatchEvent(new CustomEvent('uploaded'));
                    setTimeout(() => {
                        window.dispatchEvent(new CustomEvent('ready', { detail: data }));
                    }, 4000);
                })
                .listen('.video.error', (data) => {
                    window.dispatchEvent(new CustomEvent('failed'));
                });
        });
    </script>
@endpush
