@extends('frontpages.app')

@section('title', $post->title)
@section('meta_description', $post->excerpt)
@section('meta_author', $post->user->name ?? 'Guest')
@section('og_image', asset('images/post/' . $post->thumbnail) ?? asset('images/logo.png'))


@section('content')
    <div class="container">
        <div class="row justify-content-center">

            <!-- Blog Post Content -->
            <div class="col-lg-9 shadow rounded p-3">

                <!-- Post Title -->
                <h2 class="mb-3">{{ $post->title }}</h2>

                <!-- Meta Info -->
                <div class="mb-4 text-muted small">
                    <span><i class="fas fa-user"></i> <a
                            href="{{ route('post.author', $post->user->id) }}">{{ $post->user->name ?? 'Guest' }}</a> </span>
                    &nbsp;|&nbsp;
                    <span><i class="fas fa-calendar-alt"></i> <a
                            href="{{ route('post.archive', ['month' => $post->created_at->format('m'), 'year' => $post->created_at->format('Y')]) }}"
                            class="text-decoration-none">
                            {{ $post->created_at->format('d M Y') }}
                        </a></span>
                    &nbsp;|&nbsp;
                    <span><i class="fas fa-folder"></i>
                        @if ($post->category)
                            <a href="{{ route('post.category', $post->category->slug) }}"
                                class="text-decoration-none">{{ $post->category->title }}</a>
                        @else
                            Uncategorized
                        @endif
                    </span>
                </div>

                <!-- Featured Image -->
                @if ($post->thumbnail)
                    <img src="{{ asset('images/post/' . $post->thumbnail) }}" class="img-thumbnail rounded mb-4"
                        alt="{{ $post->title }}">
                @endif

                <!-- Post Body -->
                <div class="post-content mb-5">
                    {!! $post->content !!}
                </div>

                <!-- Tags -->
                @if ($post->tags && $post->tags->count())
                    <div class="mb-4">
                        <strong>Tags:</strong>
                        @foreach ($post->tags as $tag)
                            <a href="#" class="badge bg-success text-decoration-none">{{ $tag->name }}</a>
                        @endforeach
                    </div>
                @endif
                <!-- Author 2 - Bootstrap Brain Component -->
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="">
                            <div class="card border-light-subtle p-4">
                                <div class="row gy-3 align-items-center">
                                    <div class="col-md-4">
                                        <a href="#!" class="bsb-hover-image d-block rounded overflow-hidden">
                                            <img class="img-fluid author-avatar bsb-scale bsb-hover-scale-up" loading="lazy"
                                                src="{{ asset('images/profiles/' . $post->user->profile_image) }}"
                                                alt="{{ $post->user->name }}">
                                        </a>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <h6 class="card-subtitle mb-2 text-body-secondary">Article written by</h6>
                                            <h3 class="card-title mb-2">
                                                <a class="card-link link-dark text-decoration-none"
                                                    href="#!">{{ $post->user->name }}</a>
                                            </h3>
                                            <p class="card-text mb-3">I am skilled in all aspects of web design, from
                                                planning and development to design and testing. I also have experience
                                                in web development technologies.</p>
                                            <ul class="bsb-social-media nav m-0">
                                                <li class="nav-item">
                                                    <a class="nav-link link-dark" href="{{ $post->user->facebook }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="22"
                                                            height="22" fill="currentColor" class="bi bi-facebook"
                                                            viewBox="0 0 16 16">
                                                            <path
                                                                d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z" />
                                                        </svg>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link link-dark" href="#!">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="22"
                                                            height="22" fill="currentColor" class="bi bi-youtube"
                                                            viewBox="0 0 16 16">
                                                            <path
                                                                d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.108-.082 2.06l-.008.105-.009.104c-.05.572-.124 1.14-.235 1.558a2.007 2.007 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.007 2.007 0 0 1-1.415-1.419c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31.4 31.4 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.007 2.007 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A99.788 99.788 0 0 1 7.858 2h.193zM6.4 5.209v4.818l4.157-2.408L6.4 5.209z" />
                                                        </svg>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link link-dark" href="#!">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="22"
                                                            height="22" fill="currentColor" class="bi bi-twitter"
                                                            viewBox="0 0 16 16">
                                                            <path
                                                                d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z" />
                                                        </svg>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link link-dark" href="#!">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="22"
                                                            height="22" fill="currentColor" class="bi bi-linkedin"
                                                            viewBox="0 0 16 16">
                                                            <path
                                                                d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016a5.54 5.54 0 0 1 .016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z" />
                                                        </svg>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Share Buttons -->
                <div class="d-flex align-items-center mb-5 mr-5 mt-5">
                    <span class="me-2">Share:</span>
                    <a href="https://facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
                        target="_blank" class="btn btn-sm btn-outline-primary me-2"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}" target="_blank"
                        class="btn btn-sm btn-outline-info me-2"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.linkedin.com/shareArticle?url={{ urlencode(request()->fullUrl()) }}"
                        target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fab fa-linkedin-in"></i></a>
                </div>

                <!-- Comments Section (if using) -->
                <div class="mt-5">
                    <h4>Comments</h4>
                    @foreach ($post->comments as $comment)
                        <div class="border p-3 mb-3 rounded">
                            <strong>{{ $comment->user->name ?? 'Anonymous' }}</strong>
                            <span class="text-muted small">{{ $comment->created_at->diffForHumans() }}</span>
                            <p class="mb-0">{{ $comment->body }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="card my-4">
                    <h5 class="card-header">Leave a Comment:</h5>
                    <div class="card-body">
                        <form action="{{ route('comments.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="post_id" value="{{ $post->id }}">
                            <div class="mb-3">
                                <label for="body" class="form-label">Comment:</label>
                                <textarea class="form-control" id="body" name="body" rows="3" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>

                </div>

            </div>

            @include('components.sidebar')
        </div>
    </div>
@endsection
