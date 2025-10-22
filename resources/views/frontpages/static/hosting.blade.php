@extends('frontpages.app')

@section('title', 'Web Hosting')
@section('meta_description', 'Fast, secure, and affordable web hosting solutions by Chrootweb. Choose from our flexible hosting plans to power your website.')
@section('content')
    @include('frontpages.include.breadcrumb', ['title' => 'Web Hosting'])

    <!-- Hero Section Start -->
    <div class="container-fluid bg-primary text-white text-center py-5 mb-5">
        <div class="container py-5">
            <h1 class="display-4 fw-bold">Reliable Web Hosting Solutions</h1>
            <p class="lead mb-4">Fast, secure, and affordable hosting plans designed to power your website with 24/7 support.</p>
            <a href="#pricing" class="btn btn-light px-4 py-2">View Plans</a>
        </div>
    </div>
    <!-- Hero Section End -->

    <!-- Features Start -->
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Choose Our Hosting?</h2>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">99.9% Uptime</h5>
                    <p>Your website stays online, always.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Free SSL</h5>
                    <p>Secure your website with HTTPS for free.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">1-Click Install</h5>
                    <p>Install WordPress & other apps easily.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">24/7 Support</h5>
                    <p>Expert help whenever you need it.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Features End -->

    <!-- Pricing Plans Start -->
    <div id="pricing" class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Choose Your Hosting Plan</h2>
            <p class="text-muted">Flexible pricing packages to fit every need.</p>
        </div>
        <div class="row g-4">
            <!-- Basic Plan -->
            <div class="col-md-4">
                <div class="card text-center border-primary h-100">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Basic</h4>
                    </div>
                    <div class="card-body">
                        <h2 class="fw-bold">$4.99<span class="fs-6">/mo</span></h2>
                        <ul class="list-unstyled my-3">
                            <li>1 Website</li>
                            <li>10 GB SSD Storage</li>
                            <li>Free SSL Certificate</li>
                            <li>24/7 Support</li>
                        </ul>
                        <a href="#" class="btn btn-primary">Get Started</a>
                    </div>
                </div>
            </div>
            <!-- Standard Plan -->
            <div class="col-md-4">
                <div class="card text-center border-primary h-100 shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Standard</h4>
                    </div>
                    <div class="card-body">
                        <h2 class="fw-bold">$9.99<span class="fs-6">/mo</span></h2>
                        <ul class="list-unstyled my-3">
                            <li>10 Websites</li>
                            <li>50 GB SSD Storage</li>
                            <li>Free SSL & Daily Backups</li>
                            <li>24/7 Priority Support</li>
                        </ul>
                        <a href="#" class="btn btn-primary">Get Started</a>
                    </div>
                </div>
            </div>
            <!-- Premium Plan -->
            <div class="col-md-4">
                <div class="card text-center border-primary h-100">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Premium</h4>
                    </div>
                    <div class="card-body">
                        <h2 class="fw-bold">$14.99<span class="fs-6">/mo</span></h2>
                        <ul class="list-unstyled my-3">
                            <li>Unlimited Websites</li>
                            <li>200 GB SSD Storage</li>
                            <li>Free SSL + Advanced Security</li>
                            <li>Dedicated Support</li>
                        </ul>
                        <a href="#" class="btn btn-primary">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Pricing Plans End -->

    <!-- CTA Section Start -->
    <div class="container-fluid bg-primary text-white text-center py-5">
        <div class="container">
            <h2 class="fw-bold">Ready to Launch Your Website?</h2>
            <p class="mb-4">Choose the best hosting plan and get your site online today.</p>
            <a href="#pricing" class="btn btn-light px-4 py-2">Choose Your Plan</a>
        </div>
    </div>
    <!-- CTA Section End -->
@endsection
