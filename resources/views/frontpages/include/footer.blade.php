        <!-- Footer Start -->
        <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-xl-9">
                        <div class="mb-5">
                            <div class="row g-4">
                                <div class="col-md-6 col-lg-6 col-xl-5">
                                    <div class="footer-item">
                                        @include('components.brand')


                                        <p class="text-white mb-4">From domains to hosting, web design to
                                            security—we
                                            provide everything you need to bring your ideas online. Simple, fast,
                                            and
                                            trusted...</p>
                                        <div class="footer-btn d-flex">
                                            <a class="btn btn-md-square rounded-circle me-3"
                                                href="{{ $settings['social_media']['facebook'] }}" target="_blank"><i
                                                    class="fab fa-facebook-f"></i></a>
                                            <a class="btn btn-md-square rounded-circle me-3"
                                                href="{{ $settings['social_media']['twitter'] }}" target="_blank"><i
                                                    class="fab fa-twitter"></i></a>
                                            <a class="btn btn-md-square rounded-circle me-3"
                                                href="{{ $settings['social_media']['instagram'] }}" target="_blank"><i
                                                    class="fab fa-instagram"></i></a>
                                            <a class="btn btn-md-square rounded-circle me-0"
                                                href="{{ $settings['social_media']['linkedin'] }}" target="_blank"><i
                                                    class="fab fa-linkedin-in"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6 col-xl-3">
                                    <div class="footer-item">
                                        <h4 class="text-white mb-4">Useful Links</h4>
                                        <a class="{{ request()->is('about') ? 'text-primary' : '' }}"
                                            href="{{ route('about') }}"><i class="fas fa-angle-right me-2"></i> About
                                            Us</a>
                                        <a href="{{ route('domain') }}"><i class="fas fa-angle-right me-2"></i> Domain
                                            Registration
                                            <a href="{{ route('hosting') }}"><i class="fas fa-angle-right me-2"></i> Web
                                                Hosting</a>
                                            <a href="{{ route('installation') }}"><i
                                                    class="fas fa-angle-right me-2"></i> Installation</a>
                                            <a href="{{ route('laravel') }}"><i class="fas fa-angle-right me-2"></i>
                                                Laravel</a>
                                            <a href="{{ route('contact') }}"><i class="fas fa-angle-right me-2"></i>
                                                Contact</a>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6 col-xl-4">
                                    <div class="footer-item">
                                        <h4 class="text-white mb-4">Useful Links</h4>
                                        <a class="{{ request()->is('about') ? 'text-primary' : '' }}"
                                            href="{{ route('about') }}"><i class="fas fa-angle-right me-2"></i> About
                                            Us</a>
                                        <a href="#"><i class="fas fa-angle-right me-2"></i> Image optimizer</a>
                                        <a href="#"><i class="fas fa-angle-right me-2"></i> Image Resizer</a>
                                        <a href="#"><i class="fas fa-angle-right me-2"></i> Image Converter</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pt-5" style="border-top: 1px solid rgba(255, 255, 255, 0.08);">
                            <div class="row g-0">
                                <div class="col-12">
                                    <div class="row g-4">
                                        <div class="col-lg-6 col-xl-4">
                                            <div class="d-flex">
                                                <div class="btn-xl-square bg-primary text-white rounded p-4 me-4">
                                                    <i class="fas fa-map-marker-alt fa-2x"></i>
                                                </div>
                                                <div>
                                                    <h4 class="text-white">Address</h4>
                                                    <p class="mb-0">{{ $settings['header_settings']['location'] }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-xl-4">
                                            <div class="d-flex">
                                                <div class="btn-xl-square bg-primary text-white rounded p-4 me-4">
                                                    <i class="fas fa-envelope fa-2x"></i>
                                                </div>
                                                <div>
                                                    <h4 class="text-white">Mail Us</h4>
                                                    <p class="mb-0">{{ $settings['header_settings']['email'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-xl-4">
                                            <div class="d-flex">
                                                <div class="btn-xl-square bg-primary text-white rounded p-4 me-4">
                                                    <i class="fa fa-phone-alt fa-2x"></i>
                                                </div>
                                                <div>
                                                    <h4 class="text-white">Telephone</h4>
                                                    <p class="mb-0">{{ $settings['header_settings']['phone'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3">
                        <div class="footer-item">
                            <h4 class="text-white mb-4">Newsletter</h4>
                            <p class="text-white mb-3">Stay updated with the latest news and articles from our blog. We
                                cover a wide range of topics to keep you informed and engaged.</p>
                            <div class="position-relative rounded-pill mb-4">
                                <input class="form-control rounded-pill w-100 py-3 ps-4 pe-5" type="text"
                                    placeholder="Enter your email">
                                <button type="button"
                                    class="btn btn-primary rounded-pill position-absolute top-0 end-0 py-2 mt-2 me-2">SignUp</button>
                            </div>
                            <div class="d-flex flex-shrink-0">
                                <div class="footer-btn">
                                    <a href="#"
                                        class="btn btn-lg-square rounded-circle position-relative wow tada"
                                        data-wow-delay=".9s">
                                        <i class="fa fa-phone-alt fa-2x"></i>
                                        <div class="position-absolute" style="top: 2px; right: 12px;">
                                            <span><i class="fa fa-comment-dots text-secondary"></i></span>
                                        </div>
                                    </a>
                                </div>
                                <div class="d-flex flex-column ms-3 flex-shrink-0">
                                    <span>Call to Our Experts</span>
                                    <a href="tel:{{ $settings['header_settings']['phone'] }}"><span
                                            class="text-white">Whatsapp
                                            {{ $settings['header_settings']['phone'] }}</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->

        <!-- Copyright Start -->
        <div class="container-fluid copyright py-4">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-end mb-md-0">
                        <span class="text-body"><a href="{{ url('/') }}" class="border-bottom text-white"><i
                                    class="fas fa-copyright text-light me-2"></i>www.mostafiz4uto.xyz</a>, </span>
                    </div>
                    <div class="col-md-6 text-center text-md-start text-body">
                        All right reserved.
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-primary btn-lg-square rounded-circle back-to-top"><i
                class="fa fa-arrow-up"></i></a>

        <!-- Modal Search End -->
        <!-- JavaScript Libraries -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('assets/lib/wow/wow.min.js') }}"></script>
        <script src="{{ asset('assets/lib/easing/easing.min.js') }}"></script>
        <script src="{{ asset('assets/lib/waypoints/waypoints.min.js') }}"></script>
        <script src="{{ asset('assets/lib/counterup/counterup.min.js') }}"></script>
        <script src="{{ asset('assets/lib/lightbox/js/lightbox.min.js') }}"></script>
        <script src="{{ asset('assets/lib/owlcarousel/owl.carousel.min.js') }}"></script>
        <script src="{{ asset('assets/lib/typed.js/typed.umd.js') }}"></script>

        <!-- Template Javascript -->
        <script src="{{ asset('assets/js/main.js') }}"></script>

        </body>

        </html>
