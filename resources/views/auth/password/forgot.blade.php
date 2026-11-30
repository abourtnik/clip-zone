@extends('layouts.default')

@section('title', 'Password forget')

@section('content')
    <div class="h-full">
        <div class="row align-items-center mt-5 h-75">
            <div class="offset-1 col-xxl-8 offset-xxl-2 bg-light col-10 border border-1">
                <div class="row">
                    <div class="d-none d-xl-flex border-end d-flex justify-content-center align-items-center col-6 border-gray-200 bg-white px-0">
                        <img class="img-fluid" src="{{ asset('images/pages/forgot.png') }}" alt="Forgot password" />
                    </div>
                    <div class="col-xl-6 px-sm-5 col-12 px-3 py-5">
                        @if (session('status'))
                            <div class="alert alert-success fade show" role="alert">
                                <strong>{!! session('status') !!}</strong>
                            </div>
                        @endif
                        <h1 class="h3 fw-normal mb-5 text-center">{{ __('Password forget') }}</h1>
                        <ul class="mb-5 ps-0">
                            <li class="d-flex align-items-center mb-3 gap-3">
                                <div class="bg-info bg-opacity-75 rounded-circle border-info d-flex align-items-center justify-content-center fw-bold dot border border-1 text-white">
                                    1
                                </div>
                                <p class="mb-0">
                                    {{ __('Enter the email address associated with your account below.') }}
                                </p>
                            </li>
                            <li class="d-flex align-items-center mb-3 gap-3">
                                <div class="bg-info bg-opacity-75 rounded-circle border-info d-flex align-items-center justify-content-center fw-bold dot border border-1 text-white">
                                    2
                                </div>
                                <p class="mb-0">
                                    {{ __('You will receive an email, click on the link to choose a new password.') }}
                                </p>
                            </li>
                            <li class="d-flex align-items-center mb-3 gap-3">
                                <div class="bg-info bg-opacity-75 rounded-circle border-info d-flex align-items-center justify-content-center fw-bold dot border border-1 text-white">
                                    3
                                </div>
                                <p class="mb-0">
                                    {{ __('After validating your new password, you are connected to your account !') }}
                                </p>
                            </li>
                        </ul>
                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <div class="form-group form-floating mb-3">
                                <input
                                    type="email"
                                    @class(['form-control', 'is-invalid' => $errors->has('email')])
                                    name="email"
                                    id="email"
                                    placeholder="Email"
                                    required
                                    value="{{ old('email') }}"
                                />
                                <label for="email">{{ __('Email') }}</label>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button class="btn btn-lg btn-primary w-100" type="submit">
                                {{ __('Send me instructions') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
@endsection
