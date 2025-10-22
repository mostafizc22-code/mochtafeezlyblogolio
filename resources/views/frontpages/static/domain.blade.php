@extends('frontpages.app')

@section('title', 'Domain Registration')
@section('meta_description', 'Register your domain name instantly with Chrootweb. Affordable pricing, wide range of extensions, and secure registration with 24/7 support.')
@section('content')
    @include('frontpages.include.breadcrumb', ['title' => 'Domain Registration'])

    <!-- Hero Section Start -->
    <div class="container-fluid bg-primary text-white text-center py-5 mb-5">
        <div class="container py-5">
            <h1 class="display-4 fw-bold">Secure Your Perfect Domain Name</h1>
            <p class="lead mb-4">Your domain is the first step to building your online presence. Register your dream domain today with Chrootweb.</p>
            <a href="#domain-search" class="btn btn-light px-4 py-2">Search Your Domain</a>
        </div>
    </div>
    <!-- Hero Section End -->

    <!-- Domain Search Start -->
    <div id="domain-search" class="container py-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Find Your Domain</h2>
            <p class="text-muted">Instantly check domain availability for .com, .net, .org, and more.</p>
        </div>
        <form class="d-flex justify-content-center" method="GET" action="{{ route('domain.check') }}">
            <input type="text" name="domain" class="form-control w-50 rounded-start" placeholder="Enter your domain name (example.com)">
            <button type="submit" class="btn btn-primary rounded-end px-4">Search Now</button>
        </form>
    </div>
    <!-- Domain Search End -->

    <!-- Why Choose Us Start -->
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Register With Chrootweb?</h2>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Affordable Prices</h5>
                    <p>Competitive rates with no hidden fees.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Wide Extensions</h5>
                    <p>Choose from .com, .net, .org, .tech, .store, and more.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Domain Privacy</h5>
                    <p>Keep your personal information safe and secure.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">24/7 Support</h5>
                    <p>Our experts are always available to assist you.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Why Choose Us End -->

    <!-- Pricing Start -->
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Popular Domain Extensions</h2>
            <p class="text-muted">Find the best domain extension that suits your needs.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card text-center p-4 border-primary">
                    <h5>.com</h5>
                    <p class="fw-bold">$9.99 / year</p>
                    <a href="#domain-search" class="btn btn-primary">Register</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-4 border-primary">
                    <h5>.net</h5>
                    <p class="fw-bold">$11.99 / year</p>
                    <a href="#domain-search" class="btn btn-primary">Register</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-4 border-primary">
                    <h5>.org</h5>
                    <p class="fw-bold">$8.99 / year</p>
                    <a href="#domain-search" class="btn btn-primary">Register</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-4 border-primary">
                    <h5>.tech</h5>
                    <p class="fw-bold">$14.99 / year</p>
                    <a href="#domain-search" class="btn btn-primary">Register</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Pricing End -->

    <!-- How It Works Start -->
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">How It Works</h2>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <h5 class="fw-bold">1. Search</h5>
                <p>Enter your desired domain name.</p>
            </div>
            <div class="col-md-3">
                <h5 class="fw-bold">2. Choose</h5>
                <p>Select from available domain extensions.</p>
            </div>
            <div class="col-md-3">
                <h5 class="fw-bold">3. Register</h5>
                <p>Secure your domain in just minutes.</p>
            </div>
            <div class="col-md-3">
                <h5 class="fw-bold">4. Build</h5>
                <p>Connect it with hosting & launch your site.</p>
            </div>
        </div>
    </div>
    <!-- How It Works End -->

    <!-- CTA Section Start -->
    <div class="container-fluid bg-primary text-white text-center py-5">
        <div class="container">
            <h2 class="fw-bold">Don’t Miss Out on Your Perfect Domain</h2>
            <p class="mb-4">Register your domain today and take the first step towards building your brand online.</p>
            <a href="#domain-search" class="btn btn-light px-4 py-2">Get Started Now</a>
        </div>
    </div>
    <!-- CTA Section End -->
@endsection
<!-- End of file: mochtafeez/resources/views/frontpages/static/domain.blade.php -->