@extends('frontpages.app')

@section('title', 'Installation & Customization Services')
@section('meta_description', 'We provide professional installation and customization services for Codecanyon scripts, PHP applications, web apps, Linux tools, and software. Get expert support to fix errors and tailor solutions to your needs.')
@section('content')
    @include('frontpages.include.breadcrumb', ['title' => 'Installation & Customization'])

    <!-- Hero Section Start -->
    <div class="container-fluid bg-primary text-white text-center py-5 mb-5">
        <div class="container py-5">
            <h1 class="display-4 fw-bold">Installation & Customization Services</h1>
            <p class="lead mb-4">From setting up Codecanyon scripts to fixing website errors, we provide expert solutions to help your projects run smoothly.</p>
            <a href="#contact" class="btn btn-light px-4 py-2">Get Started</a>
        </div>
    </div>
    <!-- Hero Section End -->

    <!-- Services Description Start -->
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-md-6">
                <h2 class="fw-bold mb-3">What We Do</h2>
                <p>Our team specializes in installation, customization, and optimization of:</p>
                <ul class="list-unstyled">
                    <li>✅ Codecanyon scripts (PHP, Laravel, WordPress, etc.)</li>
                    <li>✅ Custom PHP & Web Applications</li>
                    <li>✅ Software & Linux Tools Setup</li>
                    <li>✅ Website Error Fixing & Debugging</li>
                    <li>✅ UI/UX Customization for Templates & Themes</li>
                    <li>✅ Database Setup & Configuration</li>
                </ul>
                <p class="mt-3">Whether you’ve purchased a script, need a tool configured, or want us to fix issues on your existing website, we provide reliable and fast services tailored to your needs.</p>
            </div>
            <div class="col-md-6">
                <img src="{{ asset('assets/img/services-features-67f797b6587cb.jpg') }}" alt="Installation Services" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
    <!-- Services Description End -->

    <!-- Why Choose Us Start -->
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Choose Our Services?</h2>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Expert Setup</h5>
                    <p>Professional installation and configuration for smooth performance.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Customization</h5>
                    <p>Tailored modifications to match your exact business requirements.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded h-100">
                    <h5 class="fw-bold">Quick Support</h5>
                    <p>Fast response and troubleshooting to minimize downtime.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Why Choose Us End -->

    <!-- CTA Section Start -->
    <div id="contact" class="container-fluid bg-primary text-white text-center py-5">
        <div class="container">
            <h2 class="fw-bold">Need Help With Installation or Fixing Errors?</h2>
            <p class="mb-4">Let our experts handle the technical setup and customization so you can focus on growing your business.</p>
            <a href="" class="btn btn-light px-4 py-2">Request a Service</a>
        </div>
    </div>
    <!-- CTA Section End -->
@endsection
