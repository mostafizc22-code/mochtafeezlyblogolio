@extends('frontpages.app')
@section('title', 'Verify Your Email Address')
@section('content')

    <div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="card shadow-lg p-4 text-center" style="max-width: 450px; width: 100%;">

            <a href="{{ url('/') }}" class="navbar-brand p-0">
                <h1 class="brand-title mb-0 p-1">
                    <span class="brand-web gradient-text">MOSTAFIZ4UTO</span>
                    <span class="brand-rest">.CC</span>
                </h1>
            </a>


            <p class="text-muted">
                Thanks for signing up! Before getting started, could you verify your email address by clicking
                on the link we just emailed to you? If you didn’t receive the email, we will gladly send you another.
            </p>

            <!-- Session Status -->
            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success">
                    A new verification link has been sent to your email address.
                </div>
            @endif

            <!-- Resend Verification Form -->
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-success w-100 mb-3">Resend Verification Email</button>
            </form>

            <!-- Logout Form -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-secondary w-100">Logout</button>
            </form>

        </div>
    </div>
@endsection
