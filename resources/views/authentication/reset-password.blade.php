@extends('frontpages.app')
@section('title', 'Reset Password')
@section('content')

    <div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">
            <div class="text-center mb-4">
                @include('components.brand')
                <a href="{{ route('frontpage.welcome') }}" class="navbar-brand p-0">
                    <h1 class="brand-title mb-0 p-1">
                        <span class="brand-web gradient-text">MOSTAFIZ4UTO</span>
                        <span class="brand-rest">.CC</span>
                    </h1>
                </a>
                <p class="text-muted small">Enter your new password below.</p>
            </div>

            <form method="POST" action="{{ route('password.store') }}">
                @csrf

                <!-- Token (hidden) -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                        name="email" value="{{ old('email', $request->email) }}" required autofocus>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">New Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                        name="password" required>
                    @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                        required>
                </div>

                <button type="submit" class="btn btn-success w-100">Reset Password</button>

                <div class="mt-3 text-center">
                    <a href="{{ route('login') }}" class="text-decoration-none">Back to Login</a>
                </div>
            </form>
        </div>
    </div>

@endsection
