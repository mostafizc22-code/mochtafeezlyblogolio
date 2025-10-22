@extends('frontpages.app')
@section('title', 'Videos')
@section('meta_description', 'Explore our collection of videos on web hosting, domain registration, and online security.
    Learn tips and best practices to enhance your online presence.')
@section('content')
<style>
    .laravel-embed__responsive-wrapper { position: relative; height: 0; overflow: hidden; max-width: 100%; } 
    .laravel-embed__fallback { background: rgba(0, 0, 0, 0.15); color: rgba(0, 0, 0, 0.7); display: flex; align-items: center; justify-content: center; } 
    .laravel-embed__fallback,
    .laravel-embed__responsive-wrapper iframe,
    .laravel-embed__responsive-wrapper object,
    .laravel-embed__responsive-wrapper embed { position: absolute; top: 0; left: 0; width: 100%; height: 200px; }
</style>
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Video Library</h2>
            <p class="text-muted">Watch our latest videos on web hosting, domain registration, and online security.</p>
        </div>
        <div class="row g-4">
            @foreach ($videos as $video)
                <div class="col-md-4">
                    <div class="card h-100">
                        @if ($video->thumbnail)
                            <img src="{{ asset('storage/' . $video->thumbnail) }}" class="card-img-top"
                                alt="{{ $video->title }}">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <a href="{{ route('videos.show', $video->id) }}"> <h5 class="card-title">{{ $video->title }}</h5></a>
                            
                           
                            <p class="card-text">{{ Str::limit($video->description, 100) }}</p>
                            @if (Str::contains($video->url, 'youtube.com'))
                                <x-embed url="{{ $video->url }}" />
                            @else
                                <video src="{{ $video->url ?? asset('storage/' . $video->file_path) }}"
                                    class="object-fit-cover border rounded" controls></video>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center mt-4">

        </div>
    </div>
@endsection
