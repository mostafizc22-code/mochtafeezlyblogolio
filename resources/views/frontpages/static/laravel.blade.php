@extends('frontpages.app')

@section('title', 'Web Development with Laravel')
@section('meta_description', 'We build modern, scalable, and secure web applications using Laravel. From custom solutions to enterprise-grade applications, our Laravel development services cover it all.')
@section('content')
    @include('frontpages.include.breadcrumb', ['title' => 'Laravel Development'])

    <!-- Hero Section Start -->
    <div class="container-fluid bg-primary text-white text-center py-5 mb-5">
        <div class="container py-5">
            <h1 class="display-4 fw-bold">Laravel Web Development Services</h1>
            <p class="lead mb-4">We design and develop powerful web applications using the Laravel framework — secure, scalable, and performance-driven.</p>
            <a href="#services" class="btn btn-light px-4 py-2">Explore Services</a>
        </div>
    </div>
    <!-- Hero Section End -->

    <!-- About Laravel Section -->
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold mb-3">Why Laravel?</h2>
                <p>Laravel is one of the most popular PHP frameworks, trusted by developers worldwide for building modern and scalable web applications. With elegant syntax, built-in security features, and powerful tools, Laravel is ideal for:</p>
                <ul class="list-unstyled">
                    <li>✅ Custom Web Applications</li>
                    <li>✅ Business & Enterprise Solutions</li>
                    <li>✅ REST APIs & Backend Systems</li>
                    <li>✅ E-commerce Platforms</li>
                    <li>✅ SaaS Applications</li>
                </ul>
            </div>
            <div class="col-md-6">
                <img src="{{ asset('assets/img/laravel_e1b6bec18c6c11f6a27dfc38fe718100.jpg') }}" alt="Laravel Development" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
    <!-- About Laravel End -->

    <!-- Services Start -->
    <div id="services" class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Laravel Development Services</h2>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Custom Web Apps</h5>
                    <p>Tailored Laravel solutions designed to meet your business needs.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">API Development</h5>
                    <p>Secure and scalable RESTful APIs for mobile & web integration.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">E-commerce Solutions</h5>
                    <p>Robust Laravel-powered e-commerce platforms with advanced features.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Laravel Migration</h5>
                    <p>Upgrade legacy applications to Laravel for better security and performance.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Maintenance & Support</h5>
                    <p>Ongoing support, bug fixes, and performance optimization.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Third-Party Integration</h5>
                    <p>Integrating payment gateways, APIs, and other third-party tools.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Services End -->

    <!-- Why Choose Us Start -->
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Choose Us for Laravel Development?</h2>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Expert Developers</h5>
                    <p>Skilled Laravel developers with years of experience.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Scalable Solutions</h5>
                    <p>Applications built to grow with your business.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Secure Code</h5>
                    <p>Best practices for robust and safe applications.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Full Support</h5>
                    <p>End-to-end assistance from development to deployment.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Why Choose Us End -->

    <!-- CTA Section Start -->
    <div class="container-fluid bg-primary text-white text-center py-5">
        <div class="container">
            <h2 class="fw-bold">Build Your Next Project with Laravel</h2>
            <p class="mb-4">From startups to enterprises, we create custom Laravel solutions that deliver results.</p>
            <a href="https://www.upwork.com/services/product/development-it-a-custom-laravel-website-1963619446240916767" target="_blank" class="btn btn-light px-4 py-2">Request a Free Consultation</a>
        </div>
    </div>
    <!-- CTA Section End -->
@endsection
