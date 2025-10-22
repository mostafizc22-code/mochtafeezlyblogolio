@extends('admin.app')

@section('content')


  <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
  <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>

@section('title', 'Admin - Create new post')


    <h2>Create New Post</h2>
    <p>Use the form below to create a new post.</p>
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
        <div class="col-md-6">
            <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Post Title</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="slug" class="form-label">Post Slug</label>
                    <input type="text" class="form-control" id="slug" name="slug" required>
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Post Content</label>
                    <trix-editor id="content-editor" input="content" name="content" rows="5"></trix-editor>
                    <input id="content" type="hidden" name="content">
                </div>

                <div class="mb-3">
                    <label for="thumbnail" class="form-label">Post Thumbnail</label>
                    <input type="file" class="form-control" id="thumbnail" name="thumbnail">
                </div>




                <button type="submit" class="btn btn-success">Create Post</button>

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
            </form>
        </div>
    </div>


@endsection
