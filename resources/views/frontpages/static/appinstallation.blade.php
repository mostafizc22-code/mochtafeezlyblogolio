@extends('frontpages.app')

@section('title', 'Application Installation Services')
@section('meta_description', 'We provide professional installation services for Codecanyon scripts, PHP applications, web apps, and software. Get your application installed and configured by experts.')
@section('content')
    @include('frontpages.include.breadcrumb', ['title' => 'Application Installation'])

    <!-- Hero Section Start -->
    <div class="container-fluid bg-primary text-white text-center py-5 mb-5">
        <div class="container py-5">
            <h1 class="display-4 fw-bold">Application Installation Services</h1>
            <p class="lead mb-4">From Codecanyon scripts to custom PHP apps and Linux tools — we install, configure, and optimize your applications for smooth performance.</p>
            <a href="#services" class="btn btn-light px-4 py-2">Explore Services</a>
        </div>
    </div>
    <!-- Hero Section End -->

    <!-- About Section Start -->
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold mb-3">We Install & Configure Applications</h2>
                <p>Installing scripts or applications can be tricky — server requirements, database setup, permissions, and custom configurations. That’s where we step in.</p>
                <p>We specialize in installing and configuring a wide range of applications, including:</p>
                <ul class="list-unstyled">
                    <li>✅ Codecanyon PHP & Laravel Scripts</li>
                    <li>✅ WordPress & CMS Applications</li>
                    <li>✅ Custom PHP Web Apps</li>
                    <li>✅ Linux Tools & Server Software</li>
                    <li>✅ SaaS Applications & APIs</li>
                    <li>✅ E-commerce Platforms</li>
                </ul>
                <p class="mt-3">Let us handle the technical setup so you can focus on growing your project.</p>
            </div>
            <div class="col-md-6">
                <img src="{{ asset('assets/img/laravel_e1b6bec18c6c11f6a27dfc38fe718100.jpg') }}" alt="Application Installation" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
    <!-- About Section End -->

    <!-- Services Start -->
    <div id="services" class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Installation Services</h2>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Codecanyon Scripts</h5>
                    <p>Complete installation & setup of purchased Codecanyon PHP/Laravel applications.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Custom Applications</h5>
                    <p>Deploy and configure custom-built applications with database & server setup.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Software & Tools</h5>
                    <p>Installation of Linux tools, APIs, and other server-side software for your project.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Services End -->

    <!-- Why Choose Us Start -->
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Choose Our Installation Service?</h2>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Expert Setup</h5>
                    <p>We handle complex installations with ease.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Fast Delivery</h5>
                    <p>Quick turnaround to get your app running fast.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Secure Configuration</h5>
                    <p>We follow best practices to keep your app secure.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">24/7 Support</h5>
                    <p>Dedicated support for troubleshooting & fixes.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Why Choose Us End -->

    <!-- CTA Section Start -->
    <div class="container-fluid bg-primary text-white text-center py-5">
        <div class="container">
            <h2 class="fw-bold">Need Help Installing Your Application?</h2>
            <p class="mb-4">We’ll set up your Codecanyon scripts, PHP apps, or software quickly and securely.</p>
            <a href="" class="btn btn-light px-4 py-2">Request Installation</a>
        </div>
    </div>
    <!-- CTA Section End -->
@endsection
