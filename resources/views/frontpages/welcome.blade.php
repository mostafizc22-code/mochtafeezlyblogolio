@extends('frontpages.app')
@section('title', 'Welcome to Chrootweb')
@section('content')

    <!-- Carousel Start -->
    <div class="header-carousel owl-carousel">
        <div class="header-carousel-item bg-primary">
            <div class="carousel-caption">
                <div class="container">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-7 animated fadeInLeft">
                            <div class="text-sm-center text-md-start">
                                <h4 class="text-white text-uppercase fw-bold mb-4">{{ $settings['hero_settings']['boldtext'] }}</h4>
                                
                                <h1 class="display-6 text-white mb-4">{{ $settings['hero_settings']['headline'] }}</h1>
                                <p class="mb-5 fs-5">{{ $settings['hero_settings']['description'] }}</p>
                                <div class="d-flex justify-content-center justify-content-md-start flex-shrink-0 mb-4">
                                    <a class="btn btn-light rounded-pill py-3 px-4 px-md-5 me-2" href="https://upwork.com/freelancers/~011897727a20bd1c46" target="_blank"><i
                                            class="fas fa-play-circle me-2"></i> {{ $settings['hero_settings']['buttonfirsttitle'] }}</a>
                                    <a class="btn btn-dark rounded-pill py-3 px-4 px-md-5 ms-2" href="{{ route('contact') }}">{{ $settings['hero_settings']['buttonsecondtitle'] }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 animated fadeInRight">
                            <div class="calrousel-img" style="object-fit: cover;">
                                {{-- Example for all img using Vite --}}
                                <img src="{{ asset('assets/img/mochtafeez.png') }}" class="img-fluid w-100" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- Feature Start -->
    <div class="container-fluid feature bg-light py-2">
        <div class="container py-2">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">

                <h1 class="display-6 mb-4">Reliable Web Solutions for Your Business</h1>
                <p class="mb-0">
                    We provide professional web hosting, PHP & Laravel development, and WordPress services
                    to help your business grow online with speed, security, and reliability.
                </p>
            </div>
            <div class="row g-4">
                <!-- Web Hosting -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="feature-item p-4 pt-0">
                        <div class="feature-icon p-4 mb-4">
                            <i class="fas fa-server fa-3x"></i>
                        </div>
                        <h4 class="mb-4">Web Hosting</h4>
                        <p class="mb-4">
                            Fast and secure hosting solutions with 99.9% uptimet and scalable plans
                            to keep your website running smoothly.
                        </p>
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Learn More</a>
                    </div>
                </div>
                <!-- PHP & Laravel Development -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="feature-item p-4 pt-0">
                        <div class="feature-icon p-4 mb-4">
                            <i class="fab fa-php fa-3x"></i>
                        </div>
                        <h4 class="mb-4">PHP & Laravel</h4>
                        <p class="mb-4">
                            Custom web applications built using PHP & Laravel framework, designed for performance,
                            security, and scalability.
                        </p>
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Learn More</a>
                    </div>
                </div>
                <!-- WordPress Development -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.6s">
                    <div class="feature-item p-4 pt-0">
                        <div class="feature-icon p-4 mb-4">
                            <i class="fab fa-wordpress fa-3x"></i>
                        </div>
                        <h4 class="mb-4">WordPress Solutions</h4>
                        <p class="mb-4">
                            Professional WordPress website design, customization, and optimization
                            for blogs, businesses, and e-commerce.
                        </p>
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Learn More</a>
                    </div>
                </div>
                <!-- 24/7 Support -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                    <div class="feature-item p-4 pt-0">
                        <div class="feature-icon p-4 mb-4">
                            <i class="fa fa-headphones fa-3x"></i>
                        </div>
                        <h4 class="mb-4">24/7 Expert Support</h4>
                        <p class="mb-4">
                            Our support team is always ready to assist you with hosting,
                            development, or WordPress-related issues anytime.
                        </p>
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Feature End -->

    <!-- About Start -->
    <div class="container-fluid bg-light about pb-2">
        <div class="container pb-2">
            <div class="row g-5">
                <!-- About Me / Experience -->
                <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                    <div class="about-item-content bg-white rounded p-5 h-100">
                        <h4 class="text-primary">About Me</h4>
                        <h1 class="display-4 mb-4">Web Hosting & Development Expert</h1>
                        <p>
                            Hi, I’m <strong>Mostafizur Rahman</strong>, a professional with hands-on experience in
                            <b>Web Hosting, Linux Server Management, PHP & Laravel Development, and WordPress Solutions</b>.
                            I help businesses and individuals set up reliable, secure, and scalable web solutions that
                            perform at the highest standards.
                        </p>
                        <p>
                            With years of experience working on live projects, I specialize in:
                        </p>
                        <p class="text-dark"><i class="fa fa-check text-primary me-3"></i>Linux Server Setup & Web Hosting
                        </p>
                        <p class="text-dark"><i class="fa fa-check text-primary me-3"></i>PHP & Laravel Web Applications</p>
                        <p class="text-dark"><i class="fa fa-check text-primary me-3"></i>WordPress Development &
                            Optimization</p>
                        <p class="text-dark mb-4"><i class="fa fa-check text-primary me-3"></i>Website Security &
                            Performance Tuning</p>

                        <a class="btn btn-primary rounded-pill py-3 px-5" href="#contact">Contact Me</a>
                    </div>
                </div>

                <!-- Contact / Image & Counters -->
                <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.2s">
                    <div class="bg-white rounded p-5 h-100">
                        <div class="row g-4 justify-content-center">
                            <div class="col-12">
                                <div class="rounded bg-light">
                                    <img src="{{ asset('assets/img/about-1.png') }}" class="img-fluid rounded w-100"
                                        alt="About Me">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="counter-item bg-light rounded p-3 h-100">
                                    <div class="counter-counting">
                                        <span class="text-primary fs-2 fw-bold">5+</span>
                                    </div>
                                    <h4 class="mb-0 text-dark">Years of Experience</h4>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="counter-item bg-light rounded p-3 h-100">
                                    <div class="counter-counting">
                                        <span class="text-primary fs-2 fw-bold">100+</span>
                                    </div>
                                    <h4 class="mb-0 text-dark">Projects Completed</h4>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="counter-item bg-light rounded p-3 h-100">
                                    <div class="counter-counting">
                                        <span class="text-primary fs-2 fw-bold">50+</span>
                                    </div>
                                    <h4 class="mb-0 text-dark">Happy Clients</h4>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="counter-item bg-light rounded p-3 h-100">
                                    <div class="counter-counting">
                                        <span class="text-primary fs-2 fw-bold">24/7</span>
                                    </div>
                                    <h4 class="mb-0 text-dark">Support Available</h4>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- About End -->

    <!-- Service Start -->
    <div class="container-fluid service py-2">
        <div class="container py-2">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                <h4 class="text-primary">My Services</h4>
                <h1 class="display-4 mb-4">Professional Web Solutions</h1>
                <p class="mb-0">
                    I provide reliable and scalable web services including PHP & Laravel development,
                    secure web hosting, WordPress solutions, and fixing technical errors.
                </p>
            </div>
            <div class="row g-4 justify-content-center">
                <!-- PHP & Laravel Development -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="service-item">
                        <div class="service-img">
                            <img src="{{ asset('assets/img/blog-1.png') }}" class="img-fluid rounded-top w-100"
                                alt="PHP & Laravel Development">
                            <div class="service-icon p-3">
                                <i class="fab fa-laravel fa-2x"></i>
                            </div>
                        </div>
                        <div class="service-content p-4">
                            <div class="service-content-inner">
                                <a href="#" class="d-inline-block h4 mb-4">PHP & Laravel</a>
                                <p class="mb-4">Custom web applications using Laravel & PHP built for performance, and security.</p>
                                <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Web Hosting -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="service-item">
                        <div class="service-img">
                            <img src="{{ asset('assets/img/blog-2.png') }}" class="img-fluid rounded-top w-100"
                                alt="Web Hosting">
                            <div class="service-icon p-3">
                                <i class="fas fa-server fa-2x"></i>
                            </div>
                        </div>
                        <div class="service-content p-4">
                            <div class="service-content-inner">
                                <a href="#" class="d-inline-block h4 mb-4">Web Hosting</a>
                                <p class="mb-4">Secure and fast hosting solutions with 99.9% uptime and easy server
                                    management.</p>
                                <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- WordPress Solutions -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.6s">
                    <div class="service-item">
                        <div class="service-img">
                            <img src="{{ asset('assets/img/blog-3.png') }}" class="img-fluid rounded-top w-100"
                                alt="WordPress Development">
                            <div class="service-icon p-3">
                                <i class="fab fa-wordpress fa-2x"></i>
                            </div>
                        </div>
                        <div class="service-content p-4">
                            <div class="service-content-inner">
                                <a href="#" class="d-inline-block h4 mb-4">WordPress Solutions</a>
                                <p class="mb-4">Custom WordPress websites, plugin development, and speed optimization
                                    services.</p>
                                <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Bug & Error Fixing -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                    <div class="service-item">
                        <div class="service-img">
                            <img src="{{ asset('assets/img/blog-4.png') }}" class="img-fluid rounded-top w-100"
                                alt="Bug Fixing">
                            <div class="service-icon p-3">
                                <i class="fas fa-tools fa-2x"></i>
                            </div>
                        </div>
                        <div class="service-content p-4">
                            <div class="service-content-inner">
                                <a href="#" class="d-inline-block h4 mb-4">Bug & Error Fixing</a>
                                <p class="mb-4">Quick troubleshooting and fixing issues in PHP, Laravel, WordPress, or
                                    hosting servers.</p>
                                <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- More Services Button -->
                <div class="col-12 text-center wow fadeInUp" data-wow-delay="0.2s">
                    <a class="btn btn-primary rounded-pill py-3 px-5" href="#">More Services</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Service End -->

    <!-- FAQs Start -->
    <div class="container-fluid faq-section py-2">
        <div class="container py-2">
            <div class="row g-5 align-items-center">
                <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                    <div class="h-100">
                        <div class="mb-5">
                            <h4 class="text-primary">Some Important FAQ's</h4>
                            <h1 class="display-4 mb-0">Common Frequently Asked Questions</h1>
                        </div>
                        <div class="accordion" id="accordionExample">
                            <!-- FAQ 1 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button border-0" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                        Q: Do you provide Laravel custom development?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse"
                                    aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body rounded">
                                        A: Yes, I specialize in building secure and scalable web applications using PHP &
                                        Laravel. From small business apps to large-scale systems, I can deliver custom
                                        solutions tailored to your needs.
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ 2 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Q: Do you offer web hosting services?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        A: Yes, I provide reliable and affordable hosting solutions with strong security,
                                        fast loading speeds, and 99.9% uptime. I also assist with server setup and
                                        management.
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ 3 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
                                        Q: Can you fix bugs and errors in my website?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse"
                                    aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        A: Absolutely! I quickly identify and fix issues in PHP, Laravel, WordPress, or
                                        hosting environments. Whether it's a broken feature, slow speed, or server error — I
                                        can resolve it.
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ 4 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour" aria-expanded="false"
                                        aria-controls="collapseFour">
                                        Q: Do you also work with WordPress?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        A: Yes, I develop, customize, and optimize WordPress websites. From theme
                                        customization to plugin development and speed optimization, I can handle all
                                        WordPress needs.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.4s">
                    <img src="{{ asset('assets/img/carousel-2.png') }}" class="img-fluid w-100" alt="FAQ Illustration">
                </div>
            </div>
        </div>
    </div>

    <!-- FAQs End -->

    <!-- Blog Start -->
    <div class="container-fluid blog py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                <h4 class="text-primary">From Blog</h4>
                <h1 class="display-4 mb-4">News And Updates</h1>
                <p class="mb-0">
                    Stay updated with the latest news and articles from our blog. We cover a wide range of topics to keep
                    you informed and engaged.
                </p>
            </div>
            <div class="row g-4 justify-content-center">

                @foreach ($posts as $post)
                    <div class="col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.2s">
                        <div class="blog-item">
                            <div class="blog-img">
                                @if ($post->thumbnail)
                                    <img src="{{ asset('images/post/' . $post->thumbnail) }}"
                                        class="img-fluid rounded-top w-100" alt="{{ $post->title }}">
                                @else
                                    <img src="{{ asset('assets/img/blog-1.png') }}" class="img-fluid rounded-top w-100"
                                        alt="{{ $post->title }}">
                                @endif

                                <div class="blog-categiry py-2 px-4">
                                    <span>{{ $post->category->name ?? 'Uncategorized' }}</span>
                                </div>
                            </div>

                            <div class="blog-content p-4">
                                <div class="blog-comment d-flex justify-content-between mb-3">
                                    <div class="small"><span class="fa fa-user text-primary"></span>
                                        {{ $post->user->name ?? 'Admin' }}</div>
                                    <div class="small"><span class="fa fa-calendar text-primary"></span>
                                        {{ $post->created_at->format('d M Y') }}</div>
                                    <div class="small"><span class="fa fa-comment-alt text-primary"></span>
                                        {{ $post->comments_count ?? 0 }} Comments</div>
                                </div>

                                <a href="{{ route('post.show', $post->slug) }}"
                                    class="h4 d-inline-block mb-3">{{ \Illuminate\Support\Str::limit($post->title, 50, '...') }}</a>
                                <p class="mb-3">{{ \Illuminate\Support\Str::limit($post->content, 100, '...') }}</p>
                                <a href="{{ route('post.show', $post->slug) }}" class="btn p-0">Read More <i
                                        class="fa fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
    <!-- Blog End -->



    <!-- Testimonial Start -->
    <div class="container-fluid testimonial pb-5">
        <div class="container pb-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                <h4 class="text-primary">Testimonial</h4>
                <h1 class="display-4 mb-4">What Our Customers Are Saying</h1>
                <p class="mb-0">Here’s what clients say about our web development, hosting, and support services. We
                    always focus on providing reliable, secure, and high-quality solutions for every project.
                </p>
            </div>
            <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.2s">

                <!-- Testimonial 1 -->
                <div class="testimonial-item bg-light rounded">
                    <div class="row g-0">
                        <div class="col-4 col-lg-4 col-xl-3">
                            <div class="h-100">
                                <img src="{{ asset('assets/img/testimonial-1.jpg') }}" class="img-fluid h-100 rounded"
                                    style="object-fit: cover;" alt="Client 1">
                            </div>
                        </div>
                        <div class="col-8 col-lg-8 col-xl-9">
                            <div class="d-flex flex-column my-auto text-start p-4">
                                <h4 class="text-dark mb-0">Sarah Johnson</h4>
                                <p class="mb-3">E-commerce Store Owner</p>
                                <div class="d-flex text-primary mb-3">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <p class="mb-0">“They built my Laravel-based e-commerce site quickly and professionally.
                                    Everything runs smoothly and my sales have improved. Excellent communication and
                                    support!”</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-item bg-light rounded">
                    <div class="row g-0">
                        <div class="col-4 col-lg-4 col-xl-3">
                            <div class="h-100">
                                <img src="{{ asset('assets/img/testimonial-2.jpg') }}" class="img-fluid h-100 rounded"
                                    style="object-fit: cover;" alt="Client 2">
                            </div>
                        </div>
                        <div class="col-8 col-lg-8 col-xl-9">
                            <div class="d-flex flex-column my-auto text-start p-4">
                                <h4 class="text-dark mb-0">Michael Brown</h4>
                                <p class="mb-3">Small Business Owner</p>
                                <div class="d-flex text-primary mb-3">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                    <i class="fas fa-star text-body"></i>
                                </div>
                                <p class="mb-0">“My WordPress website had errors and slow speed. They fixed everything,
                                    optimized it, and now it loads super fast. Hosting support is also top-notch!”</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="testimonial-item bg-light rounded">
                    <div class="row g-0">
                        <div class="col-4 col-lg-4 col-xl-3">
                            <div class="h-100">
                                <img src="{{ asset('assets/img/testimonial-3.jpg') }}" class="img-fluid h-100 rounded"
                                    style="object-fit: cover;" alt="Client 3">
                            </div>
                        </div>
                        <div class="col-8 col-lg-8 col-xl-9">
                            <div class="d-flex flex-column my-auto text-start p-4">
                                <h4 class="text-dark mb-0">Amina Rahman</h4>
                                <p class="mb-3">Freelance Blogger</p>
                                <div class="d-flex text-primary mb-3">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i><i class="fas fa-star text-body"></i>
                                    <i class="fas fa-star text-body"></i>
                                </div>
                                <p class="mb-0">“I needed quick help with my blog. They fixed my PHP errors the same day
                                    and explained everything clearly. Great experience overall!”</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Testimonial End -->


@endsection
