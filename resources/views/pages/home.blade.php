@extends('layouts.default')

@section('title', 'Share and Watch Amazing Videos')
@section('description', 'Enjoy the videos and music you love, upload original content, and share it all with friends, family, and the world on '.config('app.name').'.')

@section('content')
    <div class="p-0 p-sm-4">
        <videos-area url="{{ route('videos.index') }}"></videos-area>
    </div>
    @includeWhen($showPremiumModal, 'modals.premium')
@endsection
