@extends('layouts.user')

@section('title', __('Create new playlist'))

@section('content')
    {{ Breadcrumbs::render('create_playlist') }}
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
    <div class="d-flex justify-content-between align-items-center my-3">
        <h2>{{ __('Create new playlist') }}</h2>
    </div>
    <form action="{{ route('profile.playlists.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-xxl-4 mb-xxl-0 col-12 mb-4">
                <div class="card shadow-soft h-100">
                    <div class="card-body">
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
                                value="{{ old('title') }}"
                                maxlength="{{ config('validation.playlist.title.max') }}"
                                x-ref="title"
                                @keyup="count = $refs.title.value.length"
                            />
                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                <div class="form-text">{{ __('A catchy title can help you hook viewers') }}</div>
                                <div class="form-text">
                                    <span x-text="count"></span> /
                                    <span>{{ config('validation.playlist.title.max') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3" x-data="{ count: 0 }" x-init="count = $refs.description.value.length">
                            <label for="description" class="form-label">{{ __('Description') }}</label>
                            <textarea
                                class="form-control"
                                id="description"
                                rows="15"
                                name="description"
                                maxlength="{{ config('validation.playlist.description.max') }}"
                                x-ref="description"
                                @keyup="count = $refs.description.value.length"
                            >{{ old('description') }}</textarea>
                            <div class="d-flex align-items-center justify-content-end flex-wrap">
                                <div class="form-text">
                                    <span x-text="count"></span> /
                                    <span>{{ config('validation.playlist.description.max') }}</span>
                                </div>
                            </div>
                        </div>
                        <h5 class="text-primary">{{ __('Settings') }}</h5>
                        <hr />
                        <div class="row gy-3">
                            <div class="col-sm-6 col-xxl-12 col-12">
                                <label for="status" class="form-label">{{ __('Visibility') }}</label>
                                <select class="form-control" name="status" id="status" required>
                                    @foreach ($status as $id => $name)
                                        <option @selected(old('status') == $id) value="{{ $id }}">
                                            {{ __($name) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6 col-xxl-12 col-12">
                                <label for="sort" class="form-label">{{ __('Default videos order') }}</label>
                                <select class="form-control" name="sort" id="sort" required>
                                    @foreach ($sorts as $id => $name)
                                        <option @selected(old('sort') == $id) value="{{ $id }}">{{ __($name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-8 col-12">
                <playlist-videos />
            </div>
        </div>
        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('profile.playlists.index') }}" class="btn btn-secondary"> {{ __('Cancel') }} </a>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="fa-solid fa-plus"></i>
                    {{ __('Create Playlist') }}
                </button>
            </div>
        </div>
    </form>
@endsection
