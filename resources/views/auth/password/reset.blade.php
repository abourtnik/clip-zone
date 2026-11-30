@extends('layouts.default')

@section('title', 'Password reset')

@section('content')
    <div class="h-full">
        <div class="row align-items-center mt-5 h-100">
            <div class="offset-1 col-xxl-8 offset-xxl-2 bg-light col-10 border border-1">
                <div class="row">
                    <div class="d-none d-xl-flex border-end d-flex justify-content-center align-items-center col-6 border-gray-200 bg-white px-0">
                        <img class="img-fluid" src="{{ asset('images/pages/reset.jpg') }}" alt="Reset" />
                    </div>
                    <div class="col-xl-6 px-sm-5 col-12 px-3 py-5">
                        <h1 class="h3 fw-normal mb-5 text-center">Password reset</h1>
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            <div class="form-group form-floating mb-3">
                                <input
                                    type="email"
                                    value="{{ request()->get('email') }}"
                                    @class(['form-control', 'is-invalid' => $errors->has('email')])
                                    name="email"
                                    id="email"
                                    placeholder="Email"
                                    required
                                    readonly
                                />
                                <label for="email">Email</label>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group form-floating mb-3" x-data="{ show: false }">
                                <input
                                    :type="show ? 'text' : 'password'"
                                    @class(['form-control', 'is-invalid' => $errors->has('password')])
                                    name="password"
                                    id="password"
                                    placeholder="New Password"
                                    required
                                    minlength="6"
                                />
                                <button
                                    type="button"
                                    class="position-absolute translate-middle start-100 top-50 bg-transparent pe-5"
                                    @click="show = ! show"
                                >
                                    <i x-show="! show" class="fa-solid fa-eye"></i>
                                    <i x-show="show" class="fa-solid fa-eye-slash"></i>
                                </button>
                                <label for="password">New Password</label>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group form-floating mb-3" x-data="{ show: false }">
                                <input
                                    :type="show ? 'text' : 'password'"
                                    class="form-control"
                                    name="password_confirmation"
                                    id="password_confirmation"
                                    placeholder="Confirm New Password"
                                    required
                                    minlength="6"
                                />
                                <button
                                    type="button"
                                    class="position-absolute translate-middle start-100 top-50 bg-transparent pe-5"
                                    @click="show = ! show"
                                >
                                    <i x-show="! show" class="fa-solid fa-eye"></i>
                                    <i x-show="show" class="fa-solid fa-eye-slash"></i>
                                </button>
                                <label for="password_confirmation">Confirm New Password</label>
                            </div>
                            <input type="hidden" name="token" value="{{ $token }}" />
                            <button class="btn btn-lg btn-primary w-100" type="submit">Reset Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
