@extends('frontpages.app')
@section('title', 'All Posts')
@section('content')
    <!-- Blog Start -->
    <div class="container-fluid blog mb-3">
        <div class="container">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                <h4 class="text-primary">From Blog</h4>
                <p class="mb-0">
                    Stay updated with the latest news and articles from our blog. We cover a wide range of topics to keep
                    you informed and engaged.
                </p>
            </div>
            <div class="row g-4 justify-content-center">
                @foreach ($posts as $post)
                    <div class="col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.2s">
                        <div class="blog-item">
                            <a href="{{ route('post.show', $post->slug) }}">
                            <div class="blog-img">
                                <img src="{{ asset('images/post/' . $post->thumbnail) }}"
                                    class="img-fluid rounded-top w-100" alt="">
                                <div class="blog-categiry py-2 px-4">
                                    <span>{{ $post->category->title }}</span>
                                </div>
                            </div>
                            </a>
                            <div class="blog-content p-4">
                                <div class="blog-comment d-flex justify-content-between mb-3">
                                    <div class="small"><span class="fa fa-user text-primary"></span>
                                        <a href="{{ route('post.author', $post->user->id) }}">{{ $post->user->name }}</a>
                                    </div>
                                    <div class="small"><span class="fa fa-calendar text-primary"></span>
                                        <a href="{{ route('post.archive', ['month' => $post->created_at->format('m'), 'year' => $post->created_at->format('Y')]) }}"
                                            class="text-decoration-none">
                                            {{ $post->created_at->format('d M Y') }}
                                        </a>
                                    </div>
                                    <div class="small"><span class="fa fa-comment-alt text-primary"></span>
                                        {{ $post->comments_count }} Comments</div>
                                </div>
                                <a href="{{ route('post.show', $post->slug) }}"
                                    class="h4 d-inline-block mb-3">{{ $post->title }}</a>
                                <p class="mb-3">{{ $post->excerpt }}</p>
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
@endsection
