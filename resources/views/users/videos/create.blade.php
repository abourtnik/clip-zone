@use('App\Models\Video')
@use('App\Enums\VideoStatus')
@use('Diglactic\Breadcrumbs\Breadcrumbs')

@extends('layouts.user')

@section('title', __('Create new video'))

@section('content')
    {{ Breadcrumbs::render('create_video', $video) }}
    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            <p class="fw-bold">{{ __('Oups some fields are incorrect') }}</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div x-data="{status: @js((int) old('status', $video->status->value)), isScheduled: @js(VideoStatus::SCHEDULED->value)}">
        <form
            action="{{ route('user.videos.store', $video) }}"
            method="POST"
            enctype="multipart/form-data"
            id="form-video"
        >
            <div class="d-flex justify-content-between align-items-center my-3 flex-wrap">
                <h2 class="mb-0">{{ $video->title }}</h2>
                <button
                    type="submit"
                    class="btn btn-success"
                    x-data="{disabled: @js(! $video->is_uploaded)}"
                    :disabled="disabled"
                    @terminate.window="disabled = false"
                >
                    <span x-show="@js(VideoStatus::publishable()).includes(status)">{{ __('Publish Video') }}</span>
                    <span x-show="status === @js(VideoStatus::PRIVATE->value)">{{ __('Save Video') }}</span>
                    <span x-show="status === @js(VideoStatus::SCHEDULED->value)">{{ __('Schedule Video') }}</span>
                </button>
            </div>
            @csrf
            <div class="row">
                <div class="col-xl-7 col-xxl-8 order-xl-first order-last">
                    <div class="card shadow-soft h-100">
                        <div class="card-body" style="min-height: 912px">
                            <h5 class="text-primary">{{ __('Details') }}</h5>
                            <hr />
                            <div class="mb-3" x-data="{ count: 0 }" x-init="count = $refs.title.value.length">
                                <label for="title" class="form-label">{{ __('Title') }}</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="title"
                                    name="title"
                                    required
                                    value="{{ old('title', $video->title) }}"
                                    maxlength="{{ config('validation.video.title.max') }}"
                                    x-ref="title"
                                    @keyup="count = $refs.title.value.length"
                                />
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <div class="form-text">{{ __('A catchy title can help you hook viewers') }}</div>
                                    <div class="form-text">
                                        <span x-text="count"></span> /
                                        <span>{{ config('validation.video.title.max') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3" x-data="{ count: 0 }" x-init="count = $refs.description.value.length">
                                <label for="description" class="form-label">{{ __('Description') }}</label>
                                <textarea
                                    class="form-control"
                                    id="description"
                                    rows="20"
                                    name="description"
                                    maxlength="{{ config('validation.video.description.max') }}"
                                    x-ref="description"
                                    @keyup="count = $refs.description.value.length"
                                >{{ old('description') }}</textarea>
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <div class="form-text">
                                        {{ __('Writing description with keywords can help viewers find your video more easily through search') }}
                                    </div>
                                    <div class="form-text">
                                        <span x-text="count"></span> /
                                        <span>{{ config('validation.video.description.max') }}</span>
                                    </div>
                                </div>
                            </div>
                            <h5 class="text-primary mt-4">{{ __('Secondary') }}</h5>
                            <hr />
                            <div class="row">
                                <div class="col-lg-6 col-xxl-4 col-12 mb-3">
                                    <label for="category" class="form-label">{{ __('Category') }}</label>
                                    <select class="form-control" name="category_id" id="category">
                                        <option value="" selected>--- {{ __('Select Category') }} ---</option>
                                        @foreach ($categories as $category)
                                            <option
                                                @selected(old('category_id') == $category->id)
                                                value="{{ $category->id }}"
                                            >
                                                {{ __($category->title) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-6 col-xxl-4 col-12 mb-3">
                                    <label for="language" class="form-label">{{ __('Video language') }}</label>
                                    <select class="form-control" name="language" id="language">
                                        <option value="" selected>--- {{ __('Select Language') }} ---</option>
                                        @foreach ($languages as $code => $language)
                                            <option @selected(old('language') == $code) value="{{ $code }}">
                                                {{ ucfirst($language) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-12 col-xxl-4 col-12">
                                    <label
                                        for="default_comments_sort"
                                        class="form-label"
                                    >{{ __('Default comments sort') }}</label>
                                    <select
                                        class="form-control"
                                        name="default_comments_sort"
                                        id="default_comments_sort"
                                    >
                                        @foreach (['top' => 'Top comments', 'newest' => 'Newest first'] as $value => $label)
                                            <option
                                                @selected(old('default_comments_sort') == $value)
                                                value="{{ $value }}"
                                            >
                                                {{ __($label) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <h5 class="text-primary mt-3">{{ __('Playlists') }}</h5>
                            <hr />
                            <div class="row">
                                <div class="col-12">
                                    <label for="playlists" class="form-label d-none">{{ __('Playlists') }}</label>
                                    <select
                                        id="playlists"
                                        name="playlists[]"
                                        multiple
                                        placeholder="{{ __('Search Playlist') }}"
                                        autocomplete="off"
                                        class="select-multiple form-control"
                                    >
                                        @foreach ($playlists as $playlist)
                                            <option
                                                @selected(in_array($playlist->id, old('playlists', [])))
                                                value="{{ $playlist->id }}"
                                            >
                                                {{ Str::limit($playlist->title, 40) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-xxl-4 order-xl-last mb-xl-0 order-first mb-4">
                    <div class="card shadow-soft h-100">
                        <div
                            class="ratio ratio-16x9 card-img-top border-bottom"
                            x-data="{loading: false, video: @js($video->is_uploading ? false : ['url' => $video->file_url])}"
                            @uploaded.window="loading = true"
                            @terminate.window="
                                loading = false;
                                video = $event.detail;
                            "
                        >
                            <template x-if="! video">
                                <div class="bg-light-dark d-flex justify-content-center align-items-center">
                                    <div class="px-2 text-center">
                                        <div class="mb-2">{{ __('Your video is processing ...') }}</div>
                                        <div class="text-muted text-sm">
                                            {{ __('You will receive a notification once the processing is complete') }}
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <template x-if="loading">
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
                            <template x-if="video">
                                <video
                                    controls
                                    class="tw:rounded-t-md w-100"
                                    controlsList="nodownload"
                                    onloadstart="this.volume = 0.5"
                                >
                                    <source x-bind:src="video.url" type="{{ Video::MIMETYPE }}" />
                                </video>
                            </template>
                        </div>
                        <div class="card-body">
                            <div class="bg-light d-flex flex-column mt-2 gap-3 border px-3 py-2">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted fw-bold">{{ __('Video Link') }}</small>
                                        <button
                                            x-data
                                            @click="navigator.clipboard.writeText($event.currentTarget.dataset.link)"
                                            type="button"
                                            class="btn btn-sm btn-light"
                                            title="Copy video link"
                                            data-link="{{ $video->route }}"
                                            data-bs-toggle="tooltip"
                                            data-bs-trigger="click"
                                            data-bs-title="{{ __('Link copied !') }}"
                                        >
                                            <i class="fa-regular fa-copy"></i>
                                        </button>
                                    </div>
                                    <a
                                        class="text-decoration-none text-sm"
                                        href="{{ $video->route }}"
                                    >{{ $video->route }}</a>
                                </div>
                                <div>
                                    <small class="text-muted fw-bold mb-2">{{ __('Original file name') }}</small>
                                    <div class="text-sm">{{ $video->original_file_name }}</div>
                                </div>
                                <div>
                                    <small class="text-muted fw-bold mb-2">{{ __('File size') }}</small>
                                    <div class="text-sm">@size($video->size, 1)</div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted fw-bold mb-2">{{ __('Video ID') }}</small>
                                        <div class="text-sm">{{ $video->uuid }}</div>
                                    </div>
                                    <button
                                        x-data
                                        @click="navigator.clipboard.writeText($event.currentTarget.dataset.link)"
                                        type="button"
                                        class="btn btn-sm btn-light"
                                        title="Copy video ID"
                                        data-link="{{ $video->uuid }}"
                                        data-bs-toggle="tooltip"
                                        data-bs-trigger="click"
                                        data-bs-title="{{ __('ID copied !') }}"
                                    >
                                        <i class="fa-regular fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                            <h6 class="text-primary mt-4">{{ __('Visibility') }}</h6>
                            <hr class="mt-2" />
                            <div>
                                <div class="row">
                                    <div class="col-6">
                                        <label for="status" class="form-label d-none">{{ __('Visibility') }}</label>
                                        <select
                                            class="form-control"
                                            name="status"
                                            id="status"
                                            required
                                            x-model.number="status"
                                        >
                                            @foreach ($status as $id => $name)
                                                <option value="{{ $id }}">{{ __($name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6" x-show="status == isScheduled">
                                        <label
                                            for="scheduled_at"
                                            class="form-label d-none"
                                        >{{ __('Scheduled At') }}</label>
                                        <input
                                            class="form-control"
                                            type="datetime-local"
                                            id="scheduled_at"
                                            name="scheduled_at"
                                            min="{{ now()->toDateTimeLocalString('minute') }}"
                                            :required="status === isScheduled"
                                            :disabled="status !== isScheduled"
                                            value="{{ old('scheduled_at') }}"
                                        />
                                    </div>
                                </div>
                            </div>
                            <h6 class="text-primary mt-4">{{ __('Thumbnail') }}</h6>
                            <hr class="mt-2" />
                            <div class="text-muted mb-3 text-sm">
                                {{ __('Select or upload a picture that shows what\'s in your video. A good thumbnail stands out and draws viewers attention') }}
                            </div>
                            <thumbnails-select video="{{ $video->id }}"></thumbnails-select>
                            <h6 class="text-primary mt-4">{{ __('Comments and ratings') }}</h6>
                            <hr class="mt-2" />
                            <div class="d-flex flex-column gap-1">
                                <div class="form-check form-switch">
                                    <input type="hidden" value="0" name="allow_comments" />
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="allow_comments"
                                        value="1"
                                        name="allow_comments"
                                        @checked(! old() || old('allow_comments'))
                                    />
                                    <label class="form-check-label" for="allow_comments">
                                        {{ __('Allow comments on this video') }}
                                    </label>
                                </div>
                                <div class="form-check form-switch">
                                    <input type="hidden" value="0" name="show_likes" />
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="show_likes"
                                        value="1"
                                        name="show_likes"
                                        @checked(! old() || old('show_likes'))
                                    />
                                    <label class="form-check-label" for="show_likes">
                                        {{ __('Show how many viewers like this video') }}
                                    </label>
                                </div>
                            </div>
                            <h6 class="text-primary mt-4">{{ __('Ads management') }}</h6>
                            <hr class="mt-2" />
                            <div class="d-flex flex-column gap-1">
                                <div class="form-check form-switch">
                                    <input type="hidden" value="0" name="show_ad" />
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="show_ad"
                                        value="1"
                                        name="show_ad"
                                        @checked(! old() || old('show_ad'))
                                    />
                                    <label class="form-check-label" for="show_ad">
                                        {{ __('Allow ad on this video') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <div class="row mt-3">
            <div class="col-12">
                <div class="card shadow-soft h-100">
                    <div class="card-body">
                        <h5 class="text-primary">{{ __('Subtitles') }}</h5>
                        <hr />
                        <subtitles-table video="{{ $video->uuid }}"></subtitles-table>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('user.videos.index') }}" class="btn btn-primary"> {{ __('Complete Later') }} </a>
            <div class="d-flex gap-2">
                <button
                    type="submit"
                    class="btn btn-success"
                    form="form-video"
                    x-data="{disabled: @js(! $video->is_uploaded)}"
                    :disabled="disabled"
                    @terminate.window="disabled = false"
                >
                    <span x-show="@js(VideoStatus::publishable()).includes(status)">{{ __('Publish Video') }}</span>
                    <span x-show="status === @js(VideoStatus::PRIVATE->value)">{{ __('Save Video') }}</span>
                    <span x-show="status === @js(VideoStatus::SCHEDULED->value)">{{ __('Schedule Video') }}</span>
                </button>
            </div>
        </div>
    </div>
    @include('users.partials.crop')
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function (event) {
            window.PRIVATE_CHANNEL.listen('.video.uploaded', (data) => {
                window.dispatchEvent(new CustomEvent('uploaded'));
                setTimeout(() => {
                    window.dispatchEvent(new CustomEvent('terminate', { detail: data }));
                }, 4000);
            });
        });
    </script>
@endpush
