@extends('admin.app')
@section('title', 'Create Video')
@section('content')
    <div class="container mt-4">
        <div class="col-6">
            <h2>Create Video</h2>
            <p>Use the form below to create a new video.</p>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="row">
                <div class="col-md-8">
                    <form method="POST" action="{{ route('admin.videos.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="file_path" class="form-label">Upload Video File</label>
                            <input type="file" class="form-control" id="file_path" name="file_path" accept="video/*">
                        </div>
                        <div class="mb-3">
                            <label for="url" class="form-label">Or Enter Video URL</label>
                            <input type="url" class="form-control" id="url" name="url"
                                placeholder="https://example.com/video">
                        </div>
                        
                </div>
                <div class="col-md-4">
                    @foreach ($categories as $category)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="category_id" value="{{ $category->id }}"
                                id="{{ $category->id }}" />
                            <label class="form-check-label" for="{{ $category->id }}"> {{ $category->title }} </label>
                        </div>
                    @endforeach
                </div>
                <button type="submit" class="btn btn-primary">Create Video</button>
                    </form>
            </div>

        </div>
    @endsection
