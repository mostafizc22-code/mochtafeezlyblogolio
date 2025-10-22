@extends('admin.app')

  <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
  <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
@section('content')
@section('title', 'Admin - Edit post')

    <h2>Edit Page</h2>
    <p>Use the form below to edit the post.</p>
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="title" class="form-label">post Title</label>
                    <input type="text" class="form-control" id="title" value="{{ old('title', $post->title) }}" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="slug" class="form-label">post Slug</label>
                    <input type="text" class="form-control" id="slug" value="{{ old('slug', $post->slug) }}" name="slug" required>
                </div>
                <div class="mb-3">
                    <label for="thumbnail" class="form-label">Post Thumbnail</label>
                    <input type="file" class="form-control" id="thumbnail" name="thumbnail">
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">post Content</label>
                    <trix-editor id="content-editor" input="content" name="content" value="{{ old('content', $post->content) }}" >{{ old('content', $post->content) }}</trix-editor>
                    <input id="content" type="hidden" name="content">
                </div>

                
        </div>

        <div class="col-md-4">
            <h3>Select Categories</h3>
            <ul class="list-group">
                @foreach($categories as $category)
                    <li class="list-group-item">
                        <input type="radio" name="category_id" value="{{ $category->id }}"
                            id="category-{{ $category->id }}">
                        <label for="category-{{ $category->id }}">{{ $category->title }}</label>
                    </li>
                @endforeach
            </ul>
            <button type="submit" class="btn btn-success">Update post</button>
           
            </form>
        </div>
    </div>


@endsection
