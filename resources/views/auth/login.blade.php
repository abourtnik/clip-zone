@extends('layouts.default')

@section('title', 'Login')

@section('content')
    <div class="h-full">
        <div class="row align-items-center mt-5 h-75">
            <div class="offset-1 bg-light col-10 border border-1">
                <div class="row">
                    <div class="d-none d-xl-flex border-end d-flex justify-content-center align-items-center col-6 border-gray-200 bg-white px-0">
                        <img class="img-fluid" src="{{ asset('images/pages/login.png') }}" alt="Login" />
                    </div>
                    <div class="col-xl-6 px-sm-5 col-12 px-3 py-5">
                        @session('error')
                            <div class="alert alert-danger">{!! $value !!}</div>
                        @endsession
                        @if (session('success'))
                            <div class="alert alert-success fade show" role="alert">
                                <strong>{!! session('success') !!}</strong>
                            </div>
                        @endif
                        <h1 class="h3 fw-normal mb-5 text-center">{{ __('Welcome Back !') }}</h1>
                        <form method="POST" action="{{ route('login.perform') }}">
                            @csrf
                            <div class="form-group form-floating position-relative mb-3">
                                <input
                                    type="text"
                                    class="form-control"
                                    name="username"
                                    id="username"
                                    placeholder="Username"
                                    required
                                    autofocus
                                    value="{{ old('username') }}"
                                />
                                <label for="username">{{ __('Email or Username') }}</label>
                            </div>
                            <div class="form-group form-floating mb-3" x-data="{ show: false }">
                                <input
                                    :type="show ? 'text' : 'password'"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    placeholder="Password"
                                    required
                                />
                                <button
                                    type="button"
                                    class="position-absolute translate-middle start-100 top-50 bg-transparent pe-5"
                                    @click="show = ! show"
                                >
                                    <i x-show="! show" class="fa-solid fa-eye"></i>
                                    <i x-show="show" class="fa-solid fa-eye-slash"></i>
                                </button>
                                <label for="password">{{ __('Password') }}</label>
                            </div>
                            <div class="form-group d-flex justify-content-between align-items-center mb-3">
                                <div class="form-check">
                                    <input type="checkbox" id="remember" name="remember" class="form-check-input" />
                                    <label class="form-check-label" for="remember"> {{ __('Remember me') }} </label>
                                </div>
                            </div>
                            <button class="btn btn-lg btn-primary w-100" type="submit">{{ __('Sign In') }}</button>
                            <div class="text-muted mt-4 mb-3 text-center">
                                <div class="d-flex justify-content-center gap-sm-0 mb-3 flex-wrap gap-1">
                                    <span class="text-body mr-2">{{ __('Do not have an account ?') }}</span>
                                    <a href="{{ route('registration') }}" class="font-weight-bold text-decoration-none">
                                        <strong>{{ __('Sign Up') }}</strong>
                                    </a>
                                </div>
                                <a
                                    href="{{ route('password.forgot') }}"
                                    class="text-muted text-decoration-none"
                                >{{ __('Forgot your password ?') }}</a>
                            </div>
                        </form>
                        <hr />
                        <a
                            class="btn position-relative mb-2 w-100 text-center text-white"
                            href="{{ route('oauth.connect', ['service' => 'facebook']) }}"
                            style="background-color: #47639e"
                        >
                            <i class="fa-brands fa-facebook-f position-absolute translate-middle top-50 left-5"></i>
                            <span>{{ __('Sign In with Facebook') }}</span>
                        </a>
                        <a
                            class="btn position-relative w-100 text-center text-white"
                            href="{{ route('oauth.connect', ['service' => 'google']) }}"
                            style="background-color: #dd4b39"
                        >
                            <i class="fa-brands fa-google position-absolute translate-middle top-50 left-5"></i>
                            <span>{{ __('Sign In with Google') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
