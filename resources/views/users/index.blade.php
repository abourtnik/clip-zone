@use('App\Filters\Forms\User\DashboardFiltersForm')

@extends('layouts.user')

@section('title', __('Dashboard'))

@section('content')
    {!! form(FormBuilder::create(DashboardFiltersForm::class)) !!}
    <div class="row mb-4">
        <div class="col-sm-4 col-md-4 col-xl-3 col-xxl mb-xl-0 col-12 mb-4">
            <div class="card border-primary shadow">
                <div class="card-body">
                    <h5 class="card-title text-primary text-center">{{ __('Videos') }}</h5>
                    <hr />
                    <div class="d-flex align-items-center justify-content-center gap-4">
                        <i class="fa-solid fa-video fa-2x"></i>
                        <p class="card-text fs-1 text-center">{{ $videos_count }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4 col-md-4 col-xl-3 col-xxl mb-xl-0 col-12 mb-4">
            <div class="card border-primary shadow">
                <div class="card-body">
                    <h5 class="card-title text-primary text-center">{{ __('Subscribers') }}</h5>
                    <hr />
                    <div class="d-flex align-items-center justify-content-center gap-4">
                        <i class="fa-solid fa-user fa-2x"></i>
                        <p class="card-text fs-1 text-center">{{ $subscribers_count }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4 col-md-4 col-xl-3 col-xxl mb-xl-0 col-12 mb-4">
            <div class="card border-primary shadow">
                <div class="card-body">
                    <h5 class="card-title text-primary text-center">{{ __('Views') }}</h5>
                    <hr />
                    <div class="d-flex align-items-center justify-content-center gap-4">
                        <i class="fa-solid fa-eye fa-2x"></i>
                        <p class="card-text fs-1 text-center">{{ $videos_views_count }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-6 col-xl-3 col-xxl mb-sm-0 col-12 mb-4">
            <div class="card border-primary shadow">
                <div class="card-body">
                    <h5 class="card-title text-primary text-center">{{ __('Comments') }}</h5>
                    <hr />
                    <div class="d-flex align-items-center justify-content-center gap-4">
                        <i class="fa-solid fa-comment fa-2x"></i>
                        <p class="card-text fs-1 text-center">{{ $videos_comments_count }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-6 col-xl mt-xl-4 mt-xxl-0 col-12 mt-0">
            <div class="card border-primary shadow">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary text-center">{{ __('Interactions') }}</h5>
                    <hr />
                    <div class="d-flex align-items-center justify-content-center gap-5">
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-thumbs-up fa-2x"></i>
                            <p class="card-text fs-1 text-center">{{ $videos_likes_count }}</p>
                        </div>
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-thumbs-down fa-2x"></i>
                            <p class="card-text fs-1 text-center">{{ $videos_dislikes_count }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-xl-7 mb-xl-0 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center gap-3 p-3">
                    <i class="fa-solid fa-video"></i>
                    <h5 class="card-title mb-0">{{ __('Last uploaded videos') }}</h5>
                </div>
                <div class="card-body">
                    @if ($videos_count || $has_filter)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col" class="w-35" style="min-width: 250px">{{ __('Video') }}</th>
                                        <th scope="col" class="w-15">{{ __('Status') }}</th>
                                        <th scope="col" class="w-10">{{ __('Views') }}</th>
                                        <th scope="col" class="w-10">{{ __('Comments') }}</th>
                                        <th scope="col" class="w-20">{{ __('Interactions') }}</th>
                                        <th scope="col" class="w-10">{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($videos as $video)
                                        <tr>
                                            <td class="d-flex align-items-center gap-3 align-middle">
                                                <a href="{{ $video->route }}">
                                                    @include('users.videos.partials.thumbnail', ['video' => $video])
                                                </a>
                                                <small>{{ Str::limit($video->title, 30) }}</small>
                                            </td>
                                            <td class="align-middle">
                                                @include('videos.status')
                                            </td>
                                            <td class="align-middle">{{ $video->views }}</td>
                                            <td class="align-middle">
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
                                            </td>
                                            <td class="align-middle">
                                                @include('users.partials.interactions', ['item' => $video])
                                            </td>
                                            <td class="text-center align-middle">
                                                @can('update', $video)
                                                    @if ($video->is_draft)
                                                        <a
                                                            href="{{ route('profile.videos.create', $video) }}"
                                                            title="Edit draft"
                                                        >
                                                            <i class="fa-solid fa-pen"></i>
                                                        </a>
                                                    @else
                                                        <a
                                                            href="{{ route('profile.videos.edit', $video) }}"
                                                            title="Edit video"
                                                        >
                                                            <i class="fa-solid fa-pen"></i>
                                                        </a>
                                                    @endif
                                                @endcan
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="bg-light">
                                            <td colspan="7" class="text-center">
                                                <i class="fa-solid fa-video-slash fa-2x my-3"></i>
                                                <p class="fw-bold">{{ __('No matching videos for this period') }}</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="my-3 text-center">
                            <i class="fa-solid fa-upload fa-2x"></i>
                            <h5 class="my-3">{{ __('Import your first video') }}</h5>
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#video_create">
                                <i class="fa-solid fa-plus"></i>
                                {{ __('Import') }}
                            </button>
                        </div>
                    @endif
                </div>
                <div class="card-footer">
                    <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                        <a href="{{ route('profile.videos.index') }}" class="btn btn-primary btn-sm w-sm-auto w-100">
                            <i class="fa-solid fa-eye"></i>&nbsp; {{ __('See all videos') }}
                        </a>
                        <button
                            class="btn btn-success btn-sm w-sm-auto w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#video_create"
                        >
                            <i class="fa-solid fa-upload"></i>
                            {{ __('Import new video') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center gap-3 p-3">
                    <i class="fa-solid fa-user"></i>
                    <h5 class="card-title mb-0">{{ __('Last subscribers') }}</h5>
                </div>
                <div class="card-body">
                    @if ($subscribers_count || $has_filter)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">{{ __('Channel') }}</th>
                                        <th scope="col" style="min-width: 100px">{{ __('Date') }}</th>
                                        <th scope="col">{{ __('Subscribers') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($subscriptions as $subscription)
                                        <tr>
                                            <td class="align-middle">
                                                <a
                                                    href="{{ $subscription->subscriber->route }}"
                                                    class="d-flex align-items-center text-decoration-none gap-2"
                                                >
                                                    <img
                                                        class="rounded-circle"
                                                        src="{{ $subscription->subscriber->avatar_url }}"
                                                        alt="{{ $subscription->subscriber->username }} avatar"
                                                        style="width: 45px"
                                                    />
                                                    <span>{{ $subscription->subscriber->username }}</span>
                                                </a>
                                            </td>
                                            <td class="align-middle">
                                                <div
                                                    class="text-sm"
                                                    data-bs-toggle="tooltip"
                                                    data-bs-title="{{ $subscription->subscribe_at->translatedFormat('d F Y - H:i') }}"
                                                >
                                                    {{ $subscription->subscribe_at->diffForHumans() }}
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <div class="text-sm">
                                                    {{ trans_choice('subscribers', $subscription->subscriber->subscribers_count) }}
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="bg-light">
                                            <td colspan="7" class="text-center">
                                                <i class="fa-solid fa-user-slash fa-2x my-3"></i>
                                                <p class="fw-bold">
                                                    {{ __('No matching subscribers for this period') }}
                                                </p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="my-3 text-center">
                            <i class="fa-solid fa-user-slash fa-2x"></i>
                            <h5 class="my-3">{{ __('No subscriber yet') }}</h5>
                        </div>
                    @endif
                </div>
                <div class="card-footer">
                    <div class="d-flex gap-2">
                        <a href="{{ route('profile.subscribers') }}" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-eye"></i>&nbsp; {{ __('See all subscribers') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-xl-7 mb-xl-0 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center gap-3 p-3">
                    <i class="fa-solid fa-comment"></i>
                    <h5 class="card-title mb-0">{{ __('Last comments on my videos') }}</h5>
                </div>
                <div class="card-body">
                    @if ($videos_comments_count || $has_filter)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col" class="w-20">{{ __('Video') }}</th>
                                        <th scope="col" class="w-55" style="min-width: 260px">{{ __('Comment') }}</th>
                                        <th scope="col" class="w-10">{{ __('Replies') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($comments as $comment)
                                        <tr>
                                            <td class="align-start">
                                                <div class="d-flex align-items-center gap-3">
                                                    <a href="{{ $comment->video->route }}">
                                                        @include('users.videos.partials.thumbnail', ['video' => $comment->video])
                                                    </a>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <div class="d-flex align-items-center gap-3">
                                                    <a href="{{ $comment->user->route }}">
                                                        <img
                                                            class="rounded-circle"
                                                            src="{{ $comment->user->avatar_url }}"
                                                            alt="{{ $comment->user->username }} avatar"
                                                            style="width: 45px"
                                                        />
                                                    </a>
                                                    <div>
                                                        <div class="d-flex align-items-center">
                                                            <a
                                                                href="{{ $comment->user->route }}"
                                                                class="text-decoration-none text-sm"
                                                            >{{ $comment->user->username }}</a>
                                                            <small
                                                                class="text-muted"
                                                                data-bs-toggle="tooltip"
                                                                data-bs-title="{{ $comment->created_at->translatedFormat('d F Y - H:i') }}"
                                                            >&nbsp;• {{ $comment->created_at->diffForHumans() }}</small>
                                                        </div>
                                                        <x-expand-item max="180" class="d-block">
                                                            {{ $comment->content }}
                                                        </x-expand-item>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                @if ($comment->replies_count)
                                                    <div class="badge bg-info">
                                                        {{ trans_choice('replies', $comment->replies_count) }}
                                                    </div>
                                                @else
                                                    <div class="badge bg-secondary">{{ __('No replies') }}</div>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="bg-light">
                                            <td colspan="7" class="text-center">
                                                <i class="fa-solid fa-comment-slash fa-2x my-3"></i>
                                                <p class="fw-bold">{{ __('No matching comments for this period') }}</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="my-3 text-center">
                            <i class="fa-solid fa-comment-slash fa-2x"></i>
                            <h5 class="my-3">{{ __('No comments yet') }}</h5>
                        </div>
                    @endif
                </div>
                <div class="card-footer">
                    <div class="d-flex gap-2">
                        <a href="{{ route('profile.comments.index') }}" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-eye"></i>&nbsp; {{ __('See all comments') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center gap-3 p-3">
                    <i class="fa-solid fa-thumbs-up"></i>
                    <h5 class="card-title mb-0">{{ __('Last interactions on my videos') }}</h5>
                </div>
                <div class="card-body">
                    @if (($videos_likes_count + $videos_dislikes_count) > 0 || $has_filter)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">{{ __('Video') }}</th>
                                        <th scope="col" style="min-width: 150px">{{ __('User') }}</th>
                                        <th scope="col">{{ __('Interaction') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($interactions as $interaction)
                                        <tr>
                                            <td class="align-middle">
                                                <a href="{{ $interaction->likeable->route }}">
                                                    @include('users.videos.partials.thumbnail', ['video' => $interaction->likeable])
                                                </a>
                                            </td>
                                            <td class="align-middle">
                                                <a
                                                    href="{{ $interaction->user->route }}"
                                                    class="d-flex align-items-center text-decoration-none gap-2"
                                                >
                                                    <img
                                                        class="rounded-circle"
                                                        src="{{ $interaction->user->avatar_url }}"
                                                        alt="{{ $interaction->user->username }} avatar"
                                                        style="width: 45px"
                                                    />
                                                    <div class="d-flex flex-column text-sm">
                                                        <span>{{ $interaction->user->username }}</span>
                                                        <span
                                                            class="text-muted"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-title="{{ $interaction->perform_at->translatedFormat('d F Y - H:i') }}"
                                                        >{{ $interaction->perform_at->diffForHumans() }}</span>
                                                    </div>
                                                </a>
                                            </td>
                                            <td class="align-middle">
                                                @if ($interaction->status)
                                                    <div class="badge bg-success">
                                                        <i class="fa-solid fa-thumbs-up"></i>
                                                    </div>
                                                @else
                                                    <div class="badge bg-danger">
                                                        <i class="fa-solid fa-thumbs-down"></i>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="bg-light">
                                            <td colspan="7" class="text-center">
                                                <i class="fa-solid fa-bell-slash fa-2x my-3"></i>
                                                <p class="fw-bold">
                                                    {{ __('No matching interactions for this period') }}
                                                </p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="my-3 text-center">
                            <i class="fa-solid fa-eye-slash fa-2x"></i>
                            <h5 class="my-3">{{ __('No interactions yet') }}</h5>
                        </div>
                    @endif
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('profile.videos.index') }}" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-eye"></i>&nbsp; {{ __('See all interactions') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
