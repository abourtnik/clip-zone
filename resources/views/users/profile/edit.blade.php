@use(Illuminate\Support\Str)
@use(App\Enums\ProfileSection)

@extends('layouts.user')

@section('class', 'mt-0 mt-lg-3 overflow-auto')

@section('title', __('Account settings'))

@section('content')
    <div class="mx-0 mx-lg-5">
        <div class="row gx-5 gy-3">
            <div class="col-12 col-lg-3 col-xl-3 card card-body h-100">
                <nav class="nav flex-row flex-lg-column nav-pills flex-nowrap overflow-auto">
                    @foreach(ProfileSection::cases() as $s)
                        <a
                            @class([
                                'nav-link text-nowrap',
                                'active' => $section === $s,
                                $section === $s ? 'text-white' : 'text-'.$s->color()
                            ])
                            href="{{$s->editUrl()}}"
                        >
                            {{ $s->label() }}
                        </a>
                    @endforeach
                </nav>
            </div>
            <div class="col-12 col-lg-9 col-xl-9 pe-lg-0">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="tw:list-disc mb-0 d-flex flex-column gap-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if (session('status'))
                    <div class="alert alert-success fade show" role="alert">
                        <strong>{!! session('status') !!}</strong>
                    </div>
                @endif
                @include($section->view())
            </div>
        </div>
    </div>
@endsection
