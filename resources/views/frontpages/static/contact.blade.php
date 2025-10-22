@extends('frontpages.app')
@section('title', 'Contact Us')

@section('content')
@include('frontpages.include.breadcrumb', ['title' => 'Contact Us'])

<!-- Contact Start -->
<div class="container-fluid contact bg-light py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary">Contact Us</h4>
            <h1 class="display-5 mb-4">We'd love to hear from you</h1>
            <p class="mb-0">If you have questions, feedback, or collaboration ideas, feel free to get in touch using the form below.</p>
        </div>

        <div class="row g-5">
            <!-- Left: Image -->
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="contact-img d-flex justify-content-center">
                    <div class="contact-img-inner">
                        <img src="{{ asset('assets/img/contact-img.png') }}" class="img-fluid w-100" alt="Contact Illustration">
                    </div>
                </div>
            </div>

            <!-- Right: Contact Form -->
            <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.4s">
                <div>
                    <h4 class="text-primary mb-3">Send Us a Message</h4>
                    <p class="mb-4">We're here to help! Fill out the form below and we'll get back to you as soon as possible.</p>
                   
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('contact.submit') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-lg-12 col-xl-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control border-0" id="name" name="name" placeholder="Your Name" required>
                                    <label for="name">Your Name</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-xl-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control border-0" id="email" name="email" placeholder="Your Email" required>
                                    <label for="email">Your Email</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-xl-6">
                                <div class="form-floating">
                                    <input type="tel" class="form-control border-0" id="phone" name="phone" placeholder="Your Phone">
                                    <label for="phone">Your Phone</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-xl-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control border-0" name="subject" id="project" placeholder="Project">
                                    <label for="project">Subject</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control border-0" placeholder="Write your message here" name="message" id="message" style="height: 120px" required></textarea>
                                    <label for="message">Message</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="col-12 pt-5">
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3 wow fadeInUp" data-wow-delay="0.2s">
                        <div class="contact-add-item text-center">
                            <div class="contact-icon text-primary mb-3">
                                <i class="fas fa-map-marker-alt fa-2x"></i>
                            </div>
                            <h5>Our Office</h5>
                            <p>{{ $settings['header_settings']['location'] ?? '456 Elm Street, Los Angeles, CA' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 wow fadeInUp" data-wow-delay="0.4s">
                        <div class="contact-add-item text-center">
                            <div class="contact-icon text-primary mb-3">
                                <i class="fas fa-envelope fa-2x"></i>
                            </div>
                            <h5>Email</h5>
                            <p>{{ $settings['header_settings']['email'] ?? 'mochtafeez@yahoo.com' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 wow fadeInUp" data-wow-delay="0.6s">
                        <div class="contact-add-item text-center">
                            <div class="contact-icon text-primary mb-3">
                                <i class="fa fa-phone-alt fa-2x"></i>
                            </div>
                            <h5>Phone</h5>
                            <p>{{ $settings['header_settings']['phone'] ?? '+1 (555) 123-4567' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 wow fadeInUp" data-wow-delay="0.8s">
                        <div class="contact-add-item text-center">
                            <div class="contact-icon text-primary mb-3">
                                <i class="fab fa-firefox-browser fa-2x"></i>
                            </div>
                            <h5>Website</h5>
                            <p>{{ $settings['header_settings']['website'] ?? 'www.mostafiz4uto.cc' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Google Map -->
            <div class="col-12 wow fadeInUp pt-5" data-wow-delay="0.2s">
                <div class="rounded overflow-hidden">
                
                    <iframe class="rounded w-100" style="height: 400px;" 
                        src="{{ $settings['social_media']['google_map'] ?? 'https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3477.9770961697404!2d48.082704!3d29.341666999999994!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjnCsDIwJzMwLjAiTiA0OMKwMDQnNTcuNyJF!5e0!3m2!1sen!2skw!4v1759926515947!5m2!1sen!2skw' }}" 
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->
@endsection
