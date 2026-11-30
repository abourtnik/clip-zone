@extends('layouts.default')

@section('title', 'Email verification')

@section('content')
    <div class="h-full">
        <div class="row align-items-center mt-5 h-100">
            <div class="offset-1 col-xxl-8 offset-xxl-2 bg-light col-10 border border-1">
                <div class="row">
                    <div class="d-none d-xl-flex border-end d-flex justify-content-center align-items-center col-6 border-gray-200 bg-white px-0">
                        <img class="img-fluid" src="{{ asset('images/pages/register.png') }}" alt="Register" />
                    </div>
                    <div class="col-xl-6 px-sm-5 col-12 px-3 py-5">
                        <h1 class="h3 fw-normal mb-4 text-center">{{ __('Just One More Step !') }}</h1>
                        <hr />
                        <div class="d-flex flex-column justify-content-between h-70">
                            <p class="alert alert-info">
                                {{ __('Thanks for signing up! Before getting started, could you verify your email address : ' . auth()->user()->email . ' by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
                            </p>
                            <form
                                method="POST"
                                action="{{ route('verification.send') }}"
                                x-data="{timer: {{ session()->get('verification.send|'.auth()->user()->id.':next')?->isFuture() ? (int) now()->diffInSeconds(session()->get('verification.send|'.auth()->user()->id.':next')) : 0 }}}"
                                x-init="const t = setInterval(() => (timer === 0 ? clearInterval(t) : timer--), 1000);"
                            >
                                @csrf
                                <button
                                    type="submit"
                                    class="btn btn-lg btn-primary d-flex align-items-center w-100 gap-1"
                                    :disabled="timer > 0"
                                >
                                    <span>{{ __('Resend verification email') }}</span>
                                    <div x-show="timer > 0">(<span x-text="timer"></span>)</div>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
