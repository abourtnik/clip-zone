@extends('layouts.default')

@section('title', 'Contact')

@section('content')
    <div class="h-full">
        <div class="row align-items-center mt-5 h-100">
            <div class="offset-1 offset-sm-1 bg-light col-10 border border-1">
                <div class="row">
                    <div class="d-none d-xl-flex flex-column border-end d-flex justify-content-center align-items-center col-6 border-gray-200 bg-white px-0">
                        <img class="img-fluid" src="{{ asset('images/pages/contact.png') }}" alt="Contact Us" />
                    </div>
                    <div class="col-xl-6 px-sm-5 col-12 px-3 py-5">
                        <h1 class="h3 fw-normal mb-3 text-center">{{ __('Contact Us') }}</h1>
                        <hr />
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>{!! session('error') !!}</strong>
                                <button
                                    type="button"
                                    class="btn-close"
                                    data-bs-dismiss="alert"
                                    aria-label="Close"
                                ></button>
                            </div>
                        @endif
                        @if ($errors->has('cf-turnstile-response') && $errors->count() === 1)
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>{{ $errors->first('cf-turnstile-response') }}</strong>
                                <button
                                    type="button"
                                    class="btn-close"
                                    data-bs-dismiss="alert"
                                    aria-label="Close"
                                ></button>
                            </div>
                        @endif
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>{!! session('success') !!}</strong>
                                <button
                                    type="button"
                                    class="btn-close"
                                    data-bs-dismiss="alert"
                                    aria-label="Close"
                                ></button>
                            </div>
                        @endif
                        <form method="POST" action="{{ route('contact.contact') }}">
                            @csrf
                            <div class="row">
                                <div class="col-sm-6 col-12 mb-3">
                                    <label for="name" class="form-label">{{ __('Your name') }}</label>
                                    <input
                                        type="text"
                                        minlength="{{ config('validation.contact.name.min') }}"
                                        maxlength="{{ config('validation.contact.name.max') }}"
                                        @class(['form-control', 'is-invalid' => $errors->has('name')])
                                        name="name"
                                        id="name"
                                        required
                                        autofocus
                                        value="{{ old('name') }}"
                                    />
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6 col-12 mb-3">
                                    <label for="email" class="form-label">{{ __('Your email') }}</label>
                                    <input
                                        type="email"
                                        @class(['form-control', 'is-invalid' => $errors->has('email')])
                                        name="email"
                                        id="email"
                                        required
                                        value="{{ old('email') }}"
                                    />
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <input type="text" name="website" id="website" class="d-none" />
                            </div>
                            <div class="mb-3" x-data="{ count: 0 }" x-init="count = $refs.message.value.length">
                                <label for="message" class="form-label">{{ __('Your message') }}</label>
                                <textarea
                                    @class(['form-control', 'is-invalid' => $errors->has('message')])
                                    id="message"
                                    rows="15"
                                    name="message"
                                    maxlength="{{ config('validation.contact.message.max') }}"
                                    minlength="{{ config('validation.contact.message.min') }}"
                                    x-ref="message"
                                    @keyup="count = $refs.message.value.length"
                                >{{ old('message') }}</textarea>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="form-text">
                                        <span x-text="count"></span> /
                                        <span>{{ config('validation.contact.message.max') }}</span>
                                    </div>
                                    @error('message')
                                        <div @class(['invalid-feedback w-75 text-end', 'd-block' => $errors->has('message')])>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <x-turnstile action="contact" />
                            <button class="btn btn btn-primary w-100" type="submit">{{ __('Send') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
