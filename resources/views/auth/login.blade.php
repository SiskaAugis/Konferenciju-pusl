@extends('layouts.app')

@section('title', __('auth.login_title'))

@section('content')
    <div class="panel">
        <h1>{{ __('auth.login_title') }}</h1>

        <form method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">{{ __('auth.email') }}</label>
                <input type="email" id="email" name="email" autocomplete="username" autofocus
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">{{ __('auth.password') }}</label>
                <input type="password" id="password" name="password" autocomplete="current-password"
                       class="form-control @error('password') is-invalid @enderror">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-4">
                <input type="checkbox" id="remember" name="remember" value="1" class="form-check-input">
                <label for="remember" class="form-check-label">{{ __('auth.remember') }}</label>
            </div>

            <button type="submit" class="btn btn-primary btn-lg">{{ __('auth.login_button') }}</button>
        </form>
    </div>
@endsection
