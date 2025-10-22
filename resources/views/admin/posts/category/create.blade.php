@extends('admin.app')

@section('content')


  <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
  <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>

@section('title', 'Admin - Create new category')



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
        <div class="col-md-6 shadow p-3 mb-5 bg-body rounded me-2">
                <h2>Create New Category</h2>
    <p>Use the form below to create a new category.</p>
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Category Title</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="slug" class="form-label">Category Slug</label>
                    <input type="text" class="form-control" id="slug" name="slug" required>
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Category Content</label>
                    <trix-editor id="content-editor" input="content" name="description" rows="5"></trix-editor>
                    <input id="content" type="hidden" name="description">
                </div>
                

                

                <button type="submit" class="btn btn-success">Create Category</button>
            </form>
        </div>
       
        <div class="col-md-5 shadow p-3 mb-5 bg-body rounded">
            <h3>Existing Categories</h3>
            <ul class="list-group">
                @foreach($categories as $category)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $category->title }}
                        <span class="badge bg-primary rounded-pill">{{ $category->posts->count() }} Posts</span>
                    
                        <div class="ms-auto">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </li>
                    
                @endforeach
            </ul>
        </div>
    </div>


@endsection
