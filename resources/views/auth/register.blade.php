@extends('layouts.default')

@section('title', 'Register')

@section('content')
    <div class="h-full">
        <div class="row align-items-center mt-5 h-100">
            <div class="offset-1 bg-light col-10 border border-1">
                <div class="row">
                    <div class="d-none d-xl-flex border-end d-flex justify-content-center align-items-center col-6 border-gray-200 bg-white px-0">
                        <img class="img-fluid" src="{{ asset('images/pages/register.png') }}" alt="Register" />
                    </div>
                    <div class="col-xl-6 px-sm-5 col-12 px-3 py-5">
                        @error('throttle')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        @session('error')
                            <div class="alert alert-danger">{!! $value !!}</div>
                        @endsession
                        @if ($errors->has('cf-turnstile-response') && $errors->count() === 1)
                            <div class="alert alert-danger">{{ $errors->first('cf-turnstile-response') }}</div>
                        @endif
                        <h1 class="h3 fw-normal mb-5 text-center">{{ __('Create your Account !') }}</h1>
                        <form method="POST" action="{{ route('registration.perform') }}">
                            @csrf
                            <div class="form-group form-floating mb-3">
                                <input
                                    type="text"
                                    @class(['form-control', 'is-invalid' => $errors->has('username')])
                                    name="username"
                                    id="username"
                                    placeholder="Username"
                                    required
                                    minlength="{{ config('validation.user.username.min') }}"
                                    maxlength="{{ config('validation.user.username.max') }}"
                                    value="{{ old('username') }}"
                                />
                                <label for="username">{{ __('Username') }}</label>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group form-floating mb-3">
                                <input
                                    type="email"
                                    @class(['form-control', 'is-invalid' => $errors->has('email')])
                                    name="email"
                                    id="email"
                                    placeholder="Email"
                                    value="{{ old('email') }}"
                                    required
                                />
                                <label for="email">{{ __('Email') }}</label>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group form-floating mb-3" x-data="{ show: false }">
                                <input
                                    :type="show ? 'text' : 'password'"
                                    @class(['form-control', 'is-invalid' => $errors->has('password')])
                                    id="password"
                                    name="password"
                                    placeholder="Password"
                                    minlength="{{ config('validation.user.password.min') }}"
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
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group form-floating mb-3" x-data="{ show: false }">
                                <input
                                    :type="show ? 'text' : 'password'"
                                    @class(['form-control', 'is-invalid' => $errors->has('password_confirmation')])
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    placeholder="Confirm password"
                                    minlength="{{ config('validation.user.password.min') }}"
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
                                <label for="password_confirmation">{{ __('Confirm password') }}</label>
                                @error('password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-check my-4">
                                <input
                                    @class(['form-check-input', 'is-invalid' => $errors->has('cgu')])
                                    type="checkbox"
                                    id="cgu"
                                    name="cgu"
                                />
                                <label class="form-check-label" for="cgu">
                                    {!! __('registration.terms', ['link' => route('pages.terms')]) !!}
                                </label>
                                @error('cgu')
                                    <div class="invalid-feedback">
                                        {{ __('You must agree with Terms of service before creating a account.') }}
                                    </div>
                                @enderror
                            </div>
                            <x-turnstile action="registration" />
                            <button class="btn btn-lg btn-primary w-100" type="submit">{{ __('Register') }}</button>
                            <div class="text-muted d-flex justify-content-center gap-sm-0 mt-4 mb-3 flex-wrap gap-1 text-center">
                                <span class="text-body mr-2">{{ __('Already have an account ?') }}</span>
                                <a href="{{ route('login') }}" class="font-weight-bold text-decoration-none">
                                    <strong>{{ __('Sign In') }}</strong>
                                </a>
                            </div>
                        </form>
                        <hr />
                        <a
                            class="btn position-relative mb-2 w-100 text-center text-white"
                            href="{{ route('oauth.connect', ['service' => 'facebook']) }}"
                            style="background-color: #47639e"
                        >
                            <i class="fa-brands fa-facebook-f position-absolute translate-middle top-50 left-5"></i>
                            <span>{{ __('Register with Facebook') }}</span>
                        </a>
                        <a
                            class="btn position-relative w-100 text-center text-white"
                            href="{{ route('oauth.connect', ['service' => 'google']) }}"
                            style="background-color: #dd4b39"
                        >
                            <i class="fa-brands fa-google position-absolute translate-middle top-50 left-5"></i>
                            <span>{{ __('Register with Google') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
