@extends('frontpages.app')
@section('title', $video->title)
@section('meta_description', $video->description)
@section('meta_author', $video->user->name ?? 'Guest')
@section('og_image', asset('images/video/' . $video->thumbnail) ?? asset('images/logo.png'))
<link href="https://vjs.zencdn.net/8.23.4/video-js.css" rel="stylesheet" />


@section('content')
<style>
    .laravel-embed__responsive-wrapper { position: relative; height: 0; overflow: hidden; max-width: 100%; } 
    .laravel-embed__fallback { background: rgba(0, 0, 0, 0.15); color: rgba(0, 0, 0, 0.7); display: flex; align-items: center; justify-content: center; } 
    .laravel-embed__fallback,
    .laravel-embed__responsive-wrapper iframe,
    .laravel-embed__responsive-wrapper object,
    .laravel-embed__responsive-wrapper embed { position: absolute; top: 0; left: 0; width: 100%; height: 500; }
</style>
    <div class="container">
        <div class="row justify-content-center">

            <!-- Blog video Content -->
            <div class="col-lg-9 shadow rounded p-3">

                <!-- video Title -->
                <h2 class="mb-3">{{ $video->title }}</h2>

                <!-- Meta Info -->
                <div class="mb-4 text-muted small">
                    <span><i class="fas fa-user"></i> <a href="/">{{ $video->user->name ?? 'Guest' }}</a> </span>
                    &nbsp;|&nbsp;
                    <span><i class="fas fa-calendar-alt"></i> <a href="" class="text-decoration-none">
                            {{ $video->created_at->format('d M Y') }}
                        </a></span>
                    &nbsp;|&nbsp;
                    <span><i class="fas fa-folder"></i>
                        @if ($video->category)
                            <a href="" class="text-decoration-none">{{ $video->category }}</a>
                        @else
                            Uncategorized
                        @endif
                    </span>
                </div>


                <!-- video Body -->
                <div class="video-content mb-1">

                    @if (Str::contains($video->url, 'youtube.com'))
                     
                            <x-embed url="{{ $video->url }}" />
                      
                    @else
                        <video id="my-video" class="video-js col-md-12" controls preload="auto" width="auto"
                            height="600" data-setup="{}">
                            <source src="{{ $video->url ?? asset('storage/' . $video->file_path) }}" type="video/mp4" />
                            <p class="vjs-no-js">
                                To view this video please enable JavaScript, and consider upgrading to a
                                web browser that
                                <a href="https://videojs.com/html5-video-support/" target="_blank">supports HTML5 video</a>
                            </p>
                        </video>
                    @endif
                </div>




            </div>

            @include('components.sidebarvideo')
        </div>
    </div>
    <script src="https://vjs.zencdn.net/8.23.4/video.min.js"></script>
@endsection
