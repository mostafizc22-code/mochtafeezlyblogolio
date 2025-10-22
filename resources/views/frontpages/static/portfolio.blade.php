@extends('frontpages.app')
@section('title', 'All Portfolios')
@section('content')
    <!-- Blog Start -->
    <div class="container-fluid blog mb-3">
        <div class="container">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                <h4 class="text-primary">From Portfolio</h4>
                <p class="mb-0">
                    Explore our diverse portfolio showcasing our latest projects and achievements. Each entry reflects our
                    commitment to excellence and innovation.
            </div>
            <div class="row g-4 justify-content-center">
                @foreach ($portfolios as $portfolio)
                    <div class="col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.2s">
                        <div class="blog-item">
                            <div class="blog-img">
                                <img src="{{ asset($portfolio->image_path) }}" class="img-fluid rounded-top w-100"
                                    alt="">
                                <div class="blog-categiry py-2 px-4">
                                    <span>{{ $portfolio->category }}</span>
                                </div>
                            </div>
                            <div class="blog-content p-4">
                               
                                <a target="_blank" href="{{ $portfolio->project_url }}" class="h4 d-inline-block mb-3">{{ $portfolio->title }}</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Blog End -->
@endsection
