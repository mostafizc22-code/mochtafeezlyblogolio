<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>{{ $settings['header_settings']['siteTitle'] }} @yield('title', 'Chrootweb')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- SEO Meta Tags --}}
    <meta name="description" content="@yield('meta_description', 'Chrootweb is your source for web development, Laravel tutorials, and tech insights.')">
    <meta name="keywords" content="@yield('meta_keywords', 'web development, Laravel, PHP, blog, tutorial')">
    <meta name="author" content="@yield('meta_author', 'Chrootweb')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph / Facebook --}}
    <meta property="og:title" content="@yield('title', 'Chrootweb')">
    <meta property="og:description" content="@yield('meta_description', 'Chrootweb is your source for web development, Laravel tutorials, and tech insights.')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('assets/img/og-image.png'))">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Chrootweb')">
    <meta name="twitter:description" content="@yield('meta_description', 'Chrootweb is your source for web development, Laravel tutorials, and tech insights.')">
    <meta name="twitter:image" content="@yield('og_image', asset('assets/img/og-image.png'))">

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('assets/img/favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/apple-touch-icon.png') }}">




    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Inter:slnt,wght@-10..0,100..900&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/lib/animate/animate.min.css') }}" />
    <link href="{{ asset('assets/lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Bootstrap & Custom Stylesheets -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

</head>


<body>

    <!-- Topbar Start -->
    <div class="container-fluid topbar px-0 px-lg-4 bg-danger-subtle py-2 d-none d-lg-block">
        <div class="container">
            <div class="row gx-0 align-items-center">
                <div class="col-lg-8 text-center text-lg-start mb-lg-0">
                    <div class="d-flex flex-wrap">

                        <div class="border-end border-primary ps-3 pe-3">
                            <a href="mailto:{{ $settings['header_settings']['email'] }}" class="text-muted small"><i
                                    class="fas fa-envelope text-primary me-2"></i>{{ $settings['header_settings']['email'] }}</a>
                        </div>

                        <div class="ps-3">
                            <a href="tel:{{ $settings['header_settings']['phone'] }}" class="text-muted small"><i
                                    class="fas fa-phone text-primary me-2"></i>{{ $settings['header_settings']['phone'] }}</a>
                        </div>


                    </div>
                </div>
                <div class="col-lg-4 text-center text-lg-end">
                    <div class="d-flex justify-content-end">
                        <div class="d-flex border-end border-primary pe-3">
                            <a class="btn p-0 text-primary me-3" href="{{ $settings['social_media']['facebook'] }}"
                                target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn p-0 text-primary me-3" href="{{ $settings['social_media']['twitter'] }}"
                                target="_blank"><i class="fab fa-twitter"></i></a>
                            <a class="btn p-0 text-primary me-3" href="{{ $settings['social_media']['instagram'] }}"
                                target="_blank"><i class="fab fa-instagram"></i></a>
                            <a class="btn p-0 text-primary me-0" href="{{ $settings['social_media']['linkedin'] }}"
                                target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                        <div class="dropdown ms-3">
                            <a href="#" class="dropdown-toggle text-dark" data-bs-toggle="dropdown"><small><i
                                        class="fas fa-globe-europe text-primary me-2"></i> English</small></a>


                            <div class="dropdown-menu rounded">
                                <a href="{{ route('language.switch', 'en') }}"
                                    class="dropdown-item {{ app()->getLocale() == 'en' ? 'fw-bold text-primary' : '' }}">English</a>
                                <a href="{{ route('language.switch', 'bn') }}"
                                    class="dropdown-item {{ app()->getLocale() == 'bn' ? 'fw-bold text-primary' : '' }}">Bangla</a>
                                <a href="{{ route('language.switch', 'ar') }}"
                                    class="dropdown-item {{ app()->getLocale() == 'ar' ? 'fw-bold text-primary' : '' }}">العربية</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar & Hero Start -->
    <div class="container-fluid nav-bar px-0 px-lg-4 py-lg-0">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <style>
                    /* Import Google Font */
                    @import url('https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=BBH+Sans+Hegarty&family=Fugaz+One&family=Lilita+One&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap');

                    /* Gradient Animated Text */
                    .gradient-text {
                        font-family: 'Lilita One', sans-serif;
                        /* stylish font */
                        font-weight: 900;
                        font-size: 2.5rem;
                        /* larger and bolder */
                        letter-spacing: 2px;
                        /* spacing between letters */
                        background: linear-gradient(270deg, #015fc9, #dc3545, #006745, #bb2d3b);
                        background-size: 600% 600%;
                        -webkit-background-clip: text;
                        -webkit-text-fill-color: transparent;
                        animation: gradientAnimation 5s ease infinite;
                        transition: all 0.5s;
                        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
                        /* subtle shadow for depth */
                    }

                    .gradient-text:hover {
                        animation-play-state: paused;
                        -webkit-text-fill-color: #bb2d3b;
                        /* solid red on hover */
                        background: none;
                    }

                    .brand-rest {
                        font-family: 'Lilita One', sans-serif;
                        font-weight: 700;
                        font-size: 2rem;
                        color: #555;
                        /* neutral gray for .CC */
                        margin-left: 4px;
                    }

                    @keyframes gradientAnimation {
                        0% {
                            background-position: 0% 50%;
                        }

                        50% {
                            background-position: 100% 50%;
                        }

                        100% {
                            background-position: 0% 50%;
                        }
                    }
                </style>

                @include('components.brand')



                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                    <span class="fa fa-xl fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav mx-0 mx-lg-auto fw-bolder text-uppercase">
                        {{-- Home --}}
                        <a href="{{ route('frontpage.welcome') }}"
                            class="nav-item nav-link {{ request()->routeIs('frontpage.welcome') ? 'active' : '' }}">
                            <i class="fa fa-home" aria-hidden="true"></i>
                        </a>

                        {{-- Blog --}}
                        <a href="{{ route('post.index') }}"
                            class="nav-item nav-link {{ request()->routeIs('post.index') ? 'active' : '' }}">
                            Blog
                        </a>

                        {{-- Portfolio --}}
                        <a href="{{ route('portfolio.index') }}"
                            class="nav-item nav-link {{ request()->routeIs('portfolio.index') ? 'active' : '' }}">
                            Portfolio
                        </a>
                        {{-- Videos --}}
                        <a href="{{ route('videos.index') }}"
                            class="nav-item nav-link {{ request()->routeIs('videos.index') ? 'active' : '' }}">
                            Videos
                        </a>

                        {{-- Dropdown --}}
                        <div class="nav-item dropdown">
                            <a href="#"
                                class="nav-link {{ request()->is('feature.html', 'team.html', 'testimonial.html', 'FAQ.html', '404.html') ? 'active' : '' }}"
                                data-bs-toggle="dropdown">
                                <span class="dropdown-toggle">Services</span>
                            </a>
                            <div class="dropdown-menu">
                                <a href="{{ route('domain') }}"
                                    class="dropdown-item {{ request()->is('domain') ? 'active bg-danger' : '' }}">Domain
                                    Registration</a>
                                <a href="{{ route('hosting') }}"
                                    class="dropdown-item {{ request()->is('hosting') ? 'active bg-danger' : '' }}">Web
                                    Hosting</a>
                                <a href="{{ route('installation') }}"
                                    class="dropdown-item {{ request()->is('installation') ? 'active bg-danger' : '' }}">Installation
                                    & Customization</a>
                                <a href="{{ route('laravel') }}"
                                    class="dropdown-item {{ request()->is('laravel') ? 'active bg-danger' : '' }}">Web
                                    Development with Laravel</a>
                                <a href="{{ route('wordpress') }}"
                                    class="dropdown-item {{ request()->is('wordpress') ? 'active bg-danger' : '' }}">Wordpress
                                    Installation & Customization</a>
                                <a href="{{ route('appinstallation') }}"
                                    class="dropdown-item {{ request()->is('app-installation') ? 'active bg-danger' : '' }}">Application
                                    Installation (eg: Codecanyon) </a>
                                <a href="{{ route('about') }}"
                                    class="dropdown-item {{ request()->is('about') ? 'active bg-danger' : '' }}">About</a>
                            </div>
                        </div>

                        {{-- Contact --}}
                        <a href="{{ url('contact') }}"
                            class="nav-item nav-link {{ request()->is('contact') ? 'active' : '' }}">
                            Contact
                        </a>

                        {{-- Buttons --}}
                        <div class="nav-btn px-3">
                            <button class="btn-search btn btn-primary btn-md-square rounded-circle flex-shrink-0"
                                data-bs-toggle="modal" data-bs-target="#searchModal">
                                <i class="fas fa-search"></i>
                            </button>

                            @auth
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    @if (auth()->user()->role === 'admin')
                                        <a href="{{ route('admin.dashboard') }}"
                                            class="btn btn-warning rounded-pill py-2 px-4 ms-3 flex-shrink-0">
                                            <i class="fas fa-cog"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('dashboard') }}"
                                        class="btn btn-primary rounded-pill py-2 px-4 ms-3 flex-shrink-0">
                                        <i class="fas fa-user"></i>

                                    </a>
                                    <button type="submit"
                                        class="btn btn-danger rounded-pill py-2 px-4 ms-3 flex-shrink-0">
                                        <i class="fas fa-sign-out-alt"></i>

                                    </button>
                                </form>
                            @endauth

                            @guest
                                <a href="{{ route('login') }}"
                                    class="btn btn-primary btn-md-square rounded-circle  py-1 px-2 ms-5 flex-shrink-0">
                                    <i class="fas fa-key"></i>
                                </a>
                                <a href="{{ route('register') }}"
                                    class="btn btn-primary btn-md-square rounded-circle  py-1 px-2 ms-1 flex-shrink-0">
                                    <i class="fas fa-user-plus"></i>
                                </a>

                            @endguest
                        </div>
                    </div>
                </div>
            </nav>

        </div>
    </div>
    <!-- Navbar & Hero End -->

    <!-- Modal Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content rounded-0">
                <form action="{{ route('post.index') }}" method="GET"> {{-- use GET --}}
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex align-items-center bg-primary">
                        <div class="input-group w-75 mx-auto d-flex">
                            <input type="text" class="form-control p-3" name="search"
                                value="{{ request('search') }}" placeholder="keywords"
                                aria-describedby="search-icon-1">
                            <button type="submit" id="search-icon-1"
                                class="btn bg-light border input-group-text p-3">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Search End -->
