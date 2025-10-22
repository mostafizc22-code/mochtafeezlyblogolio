@extends('frontpages.app')

@section('title', 'WordPress Installation & Customization')
@section('meta_description', 'We provide professional WordPress installation and customization services. From theme setup to plugin integration and error fixing, our experts help you build a powerful website.')
@section('content')
    @include('frontpages.include.breadcrumb', ['title' => 'WordPress Services'])

    <!-- Hero Section Start -->
    <div class="container-fluid bg-primary text-white text-center py-5 mb-5">
        <div class="container py-5">
            <h1 class="display-4 fw-bold">WordPress Installation & Customization</h1>
            <p class="lead mb-4">Get your WordPress site up and running with expert installation, theme setup, plugin integration, and custom modifications tailored to your needs.</p>
            <a href="#services" class="btn btn-light px-4 py-2">Explore Services</a>
        </div>
    </div>
    <!-- Hero Section End -->

    <!-- About Section Start -->
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold mb-3">Why WordPress?</h2>
                <p>WordPress powers over 40% of websites worldwide, making it the most popular CMS for businesses, blogs, and e-commerce. It’s flexible, easy to manage, and comes with thousands of plugins and themes to expand functionality.</p>
                <p>We help you install, customize, and optimize your WordPress site so you can focus on growing your business while we handle the tech.</p>
            </div>
            <div class="col-md-6">
                <img src="{{ asset('assets/img/wordpress_1bCCPd1492874751.png') }}" alt="WordPress Installation" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
    <!-- About Section End -->

    <!-- Services Start -->
    <div id="services" class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our WordPress Services</h2>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Installation & Setup</h5>
                    <p>Fresh WordPress installation with database configuration and initial setup.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Theme Installation</h5>
                    <p>Setup & customize premium or free themes to match your brand identity.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Plugin Integration</h5>
                    <p>Install & configure essential plugins like SEO, security, payments, and more.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">E-commerce Setup</h5>
                    <p>WooCommerce installation and customization for online stores.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Customization</h5>
                    <p>Custom changes in themes, templates, or functionality to suit your needs.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Error Fixing</h5>
                    <p>Debugging and fixing WordPress, theme, or plugin-related issues.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Services End -->

    <!-- Why Choose Us Start -->
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Choose Our WordPress Services?</h2>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Expert Setup</h5>
                    <p>Quick and professional WordPress installation & optimization.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Custom Design</h5>
                    <p>Tailored theme customization for your business needs.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Secure & Optimized</h5>
                    <p>We apply best practices for speed, performance, and security.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">24/7 Support</h5>
                    <p>We’re always here to fix issues and answer your questions.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Why Choose Us End -->

    <!-- CTA Section Start -->
    <div class="container-fluid bg-primary text-white text-center py-5">
        <div class="container">
            <h2 class="fw-bold">Need Help With WordPress?</h2>
            <p class="mb-4">Whether it’s installation, customization, or fixing errors, our experts are here to help.</p>
            <a href="https://www.upwork.com/services/product/development-it-a-fast-secure-and-seo-friendly-wordpress-website-1963611542394638899" target="_blank" class="btn btn-light px-4 py-2">Request a Service</a>
        </div>
    </div>
    <!-- CTA Section End -->
@endsection
