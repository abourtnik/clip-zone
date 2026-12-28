@use('App\Filters\Forms\User\VideoFiltersForm')

@extends('layouts.user')

@section('title', __('My videos'))

@section('content')
    @if ($videos->total() || request()->all())
        <div x-data="{ selected: [], video: {} }">
            {{ Breadcrumbs::render('videos') }}
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-md-center my-3 gap-3">
                <h2 class="mb-0">{{ __('My Videos') }}</h2>
                <div class="d-flex flex-column flex-sm-row align-items-start align-items-md-center gap-1">
                    <button
                        x-show.important="selected.length > 0"
                        class="btn btn-danger d-flex align-items-center gap-1"
                        data-bs-toggle="modal"
                        data-bs-target="#mass_delete"
                        type="button"
                    >
                        <i class="fa-solid fa-trash me-1"></i>
                        <span x-text="'{{ __('Delete :count :video', ['count' => '__COUNT__', 'video' => '__VIDEO__']) }}'.replace('__COUNT__', selected.length).replace('__VIDEO__', selected.length > 1 ? 'videos' : 'video')"></span>
                    </button>
                    <button
                        class="btn btn-success d-flex align-items-center gap-1"
                        data-bs-toggle="modal"
                        data-bs-target="#video_create"
                    >
                        <i class="fa-solid fa-upload"></i>
                        &nbsp;<span>{{ __('Import new video') }}</span>
                    </button>
                </div>
            </div>
            <hr />
            {!! form(FormBuilder::create(VideoFiltersForm::class)) !!}
            <form action="{{ route('profile.videos.mass-delete') }}" method="POST" id="delete-form" x-ref="deleteForm">
                @csrf
                @method('DELETE')
            </form>
            <div class="table-responsive">
                <table class="table-bordered table-striped table">
                    <thead>
                        <tr style="border-top: 3px solid #0d6efd">
                            <th scope="col"></th>
                            <th scope="col" class="w-40" style="min-width: 400px">{{ __('Video') }}</th>
                            <th scope="col">{{ __('Status') }}</th>
                            <th scope="col" style="min-width: 180px">{{ __('Date') }}</th>
                            <th scope="col">{{ __('Views') }}</th>
                            <th scope="col">{{ __('Category') }}</th>
                            <th scope="col">{{ __('Comments') }}</th>
                            <th scope="col" style="min-width: 170px">{{ __('Interactions') }}</th>
                            <th scope="col">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($videos as $video)
                            <tr class="bg-light">
                                <td class="align-middle">
                                    <div class="form-check">
                                        <input
                                            name="ids[]"
                                            class="form-check-input"
                                            type="checkbox"
                                            x-model="selected"
                                            value="{{ $video->id }}"
                                            id="video-{{ $video->id }}"
                                            form="delete-form"
                                        />
                                        <label class="form-check-label" for="video-{{ $video->id }}"></label>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <div class="badge tw:bg-black mb-3">
                                        {{ $video->duration }} -
                                        @size($video->size)
                                    </div>
                                    <div class="d-flex gap-3">
                                        <a href="{{ $video->route }}">
                                            @include('users.videos.partials.thumbnail')
                                        </a>
                                        <div class="d-flex flex-column align-items-start gap-2">
                                            <a
                                                class="text-decoration-none text-black"
                                                href="{{ $video->route }}"
                                            >{{ Str::limit($video->title, 100), '...' }}</a>
                                            <div class="text-muted text-sm">
                                                {{ Str::limit($video->description, 75), '...' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    @include('videos.status')
                                </td>
                                <td class="align-middle">
                                    <small>{{ $video->date->translatedFormat('d F Y H:i') }}</small>
                                    <div class="text-muted text-sm">{{ $video->status->dateLabel() }}</div>
                                </td>
                                <td class="align-middle">
                                    @if ($video->is_created)
                                        @if ($video->views)
                                            <a
                                                href="{{ route('profile.videos.show', $video) }}"
                                                class="text-decoration-none"
                                            >
                                                <span class="badge tw:bg-black">{{ trans_choice('views', $video->views) }}</span>
                                            </a>
                                        @else
                                            <div class="badge bg-secondary">{{ __('No views') }}</div>
                                        @endif
                                    @endif
                                </td>
                                <td class="align-middle">
                                    @if ($video->is_created)
                                        @if ($video->category)
                                            <div class="badge tw:bg-black">{{ __($video->category->title) }}</div>
                                        @else
                                            <div class="badge bg-secondary">{{ __('No category') }}</div>
                                        @endif
                                    @endif
                                </td>
                                <td class="align-middle">
                                    @if ($video->is_created)
                                        @if ($video->comments_count)
                                            <a
                                                href="{{ route('profile.comments.index') .'?video='.$video->id }}"
                                                class="text-decoration-none"
                                            >
                                                <span class="badge tw:bg-black">{{ trans_choice('comments', $video->comments_count) }}</span>
                                            </a>
                                        @else
                                            <div class="badge bg-secondary">{{ __('No comments') }}</div>
                                        @endif
                                        @if (! $video->allow_comments)
                                            <div class="badge bg-danger">{{ __('Disabled') }}</div>
                                        @endif
                                    @endif
                                </td>
                                <td class="align-middle">
                                    @if ($video->is_created)
                                        @include('users.partials.interactions', ['item' => $video])
                                        <div class="d-flex align-items-center gap-1">
                                            @if ($video->interactions_count)
                                                <div
                                                    class="badge bg-primary mt-2"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#video_likes"
                                                    style="cursor: pointer"
                                                    data-id="{{ $video->id }}"
                                                >
                                                    {{ __('Details') }}
                                                </div>
                                            @endif
                                            @if (! $video->show_likes)
                                                <div class="badge bg-danger mt-2">{{ __('Disabled') }}</div>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    <div class="d-flex gap-1">
                                        @can('update', $video)
                                            @if ($video->is_draft)
                                                <a
                                                    href="{{ route('profile.videos.create', $video) }}"
                                                    class="btn btn-primary btn-sm"
                                                    title="{{ __('Edit draft') }}"
                                                >
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>
                                            @else
                                                <a
                                                    href="{{ route('profile.videos.edit', $video) }}"
                                                    class="btn btn-primary btn-sm"
                                                    title="{{ __('Edit video') }}"
                                                >
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>
                                            @endif
                                        @endcan
                                        <button
                                            type="button"
                                            title="{{ __('Delete video') }}"
                                            class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#delete_video"
                                            data-title="{{ $video->title }}"
                                            data-slug="{{ $video->slug }}"
                                            data-infos="{{ trans_choice('views', $video->views) }} • {{ $video->created_at->translatedFormat('d F Y') }}"
                                            data-poster="{{ $video->thumbnail_url }}"
                                            data-route="{{ route('profile.videos.destroy', $video) }}"
                                            data-download="{{ route('video.download', $video) }}"
                                            data-can-download="{{ auth()->user()->can('download', $video) }}"
                                            data-comments="{{ trans_choice('comments', $video->comments_count) }}"
                                            data-likes="{{ trans_choice('likes', $video->likes_count) }}"
                                            data-dislikes="{{ trans_choice('dislikes', $video->dislikes_count) }}"
                                            @click="video = $el.dataset"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                        @if ($video->is_created)
                                            <a
                                                href="{{ route('profile.videos.show', $video) }}"
                                                class="btn btn-success btn-sm"
                                                title="{{ __('See video statistics') }}"
                                            >
                                                <i class="fa-solid fa-chart-simple"></i>
                                            </a>
                                        @endif
                                        @can('pin', $video)
                                            <form
                                                action="{{ route('profile.videos.pin', $video) }}"
                                                method="POST"
                                                class="d-inline-block"
                                            >
                                                @csrf
                                                <button
                                                    class="btn btn-secondary btn-sm"
                                                    title="{{ __('Pin video') }}"
                                                    type="submit"
                                                >
                                                    <i class="fa-solid fa-thumbtack"></i>
                                                </button>
                                            </form>
                                        @elsecan('unpin', $video)
                                            <form
                                                action="{{ route('profile.videos.unpin', $video) }}"
                                                method="POST"
                                                class="d-inline-block"
                                            >
                                                @csrf
                                                <button
                                                    class="btn btn-secondary btn-sm"
                                                    title="{{ __('Unpin video') }}"
                                                    type="submit"
                                                >
                                                    <i class="fa-solid fa-link-slash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                        @can('download', $video)
                                            <a
                                                download="{{ $video->slug }}"
                                                href="{{ route('video.download', $video) }}"
                                                class="btn btn-dark btn-sm"
                                                title="{{ __('Download video') }}"
                                            >
                                                <i class="fa-solid fa-download"></i>
                                            </a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">
                                    <i class="fa-solid fa-database fa-2x my-3"></i>
                                    <p class="fw-bold">{{ __('No matching videos') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $videos->links() }}
            @include('users.videos.modals.delete')
            @include('videos.modals.interactions')
            @include('users.videos.modals.mass-delete')
        </div>
    @else
        <div class="card shadow">
            <div class="card-body d-flex justify-content-center align-items-center">
                <div class="my-3 text-center">
                    <i class="fa-solid fa-upload fa-2x"></i>
                    <h5 class="my-3">{{ __('Import your first video') }}</h5>
                    <div class="text-muted my-3">{{ __('Ready to share your talents with the world ?') }}</div>
                    <button class="btn btn-success btn" data-bs-toggle="modal" data-bs-target="#video_create">
                        <i class="fa-solid fa-plus"></i>
                        {{ __('Import') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
@endsection
