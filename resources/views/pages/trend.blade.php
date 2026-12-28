@extends('layouts.default')

@section('title', 'Trending')
@section('description', 'The pulse of what&#39;s trending on '.config('app.name').'. Check out the latest music videos, trailers, comedy clips, and everything else that people are watching right now.')

@section('content')
    <div class="p-0 p-sm-4">
        <videos-area url="{{ route('videos.trend') }}" />
    </div>
@endsection
