@extends('admin.app')

  <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
  <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
@section('content')
@section('title', 'Admin - Edit Page')

    <h2>Edit Page</h2>
    <p>Use the form below to edit the page.</p>

    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('admin.pages.update', $page->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="title" class="form-label">Page Title</label>
                    <input type="text" class="form-control" id="title" value="{{ old('title', $page->title) }}" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="slug" class="form-label">Page Slug</label>
                    <input type="text" class="form-control" id="slug" value="{{ old('slug', $page->slug) }}" name="slug" required>
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Page Content</label>
                    <trix-editor id="content-editor" input="content" name="content" value="{{ old('content', $page->content) }}" >{{ old('content', $page->content) }}</trix-editor>
                    <input id="content" type="hidden" name="content" value="{{ old('content', $page->content) }}">
                </div>

                <button type="submit" class="btn btn-success">Update Page</button>
            </form>
        </div>
    </div>


@endsection
