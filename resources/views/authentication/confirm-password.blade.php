@extends('frontpages.app')
@section('title', 'Confirm Password')
@section('content')

    <div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">
            <div class="text-center mb-4">
                <a href="{{ route('frontpage.welcome') }}" class="navbar-brand p-0">
                    <h1 class="brand-title mb-0 p-1">
                        <span class="brand-web gradient-text">MOSTAFIZ4UTO</span>
                        <span class="brand-rest">.CC</span>
                    </h1>
                </a>

                <h4 class="mt-2">Confirm Password</h4>
                <p class="text-muted small">Please confirm your password before continuing.</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                        name="password" required autocomplete="current-password">
                    @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success w-100">Confirm</button>

                <div class="mt-3 text-center">
                    <a href="{{ route('password.request') }}" class="text-decoration-none">Forgot Your Password?</a>
                </div>
            </form>
        </div>
    </div>

@endsection
