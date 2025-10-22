@extends('admin.app')

  <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
  <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
@section('content')
@section('title', 'Admin - Edit Category')

    <h2>Edit Category</h2>
    <p>Use the form below to edit the category.</p>

    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="title" class="form-label">Category Title</label>
                    <input type="text" class="form-control" id="title" value="{{ old('title', $category->title) }}" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="slug" class="form-label">Category Slug</label>
                    <input type="text" class="form-control" id="slug" value="{{ old('slug', $category->slug) }}" name="slug" required>
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Category Content</label>
                    <trix-editor id="content-editor" input="content" name="content" value="{{ old('content', $category->content) }}" >{{ old('content', $category->content) }}</trix-editor>
                    <input id="content" type="hidden" name="content" value="{{ old('content', $category->content) }}">
                </div>

                <button type="submit" class="btn btn-success">Update Category</button>
            </form>
        </div>
    </div>


@endsection
