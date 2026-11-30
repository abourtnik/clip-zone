@extends('layouts.default')

@section('title', $category->title.' videos')

@section('class', 'px-0')
@section('style', 'margin-top: 0 !important')

@section('content')
    <div class="position-relative">
        <img
            class="w-100"
            src="{{ $category->background_url }}"
            alt="{{ $category->title }} background"
            style="height: 400px; object-fit: cover"
        />
        <h1 class="position-absolute translate-middle start-50 top-50 z-1 w-100 text-center text-white">
            {{ __($category->title) }}
        </h1>
        <div class="position-absolute bg-dark bg-opacity-50 top-0 right-0 h-100 w-100"></div>
        <strong class="position-absolute end-0 bottom-0 z-1 p-2 text-white">{{ trans_choice('videos', $category->videos_count) }}</strong>
    </div>
    <div class="container-fluid px-sm-3 mt-3 px-0">
        @if ($category->videos_count)
            <videos-area url="{{ route('categories.videos', $category) }}" />
        @else
            <div class="h-full">
                <div class="row mt-5">
                    <div class="offset-1 bg-light bg-light col-10 border p-4 text-center">
                        <i class="fa-solid fa-video-slash fa-7x mb-3"></i>
                        <h2>{{ __('No videos found') }}</h2>
                        <p class="text-muted">
                            {{ __('Sorry, no videos are available yet. Please check back later for updates.') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
