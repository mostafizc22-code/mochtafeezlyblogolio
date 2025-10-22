create category form with list of categories and delete edit button page will be 2 columns
@extends('admin.app')
@section('title', 'Create Video Category')
@section('content')
    <div class="app-title">
        <div>
            <h1><i class="fa fa-tags"></i> Create Video Category</h1>
            <p>Create a new video category</p>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="tile">
                <h3 class="tile-title">Create a New Video Category</h3>
                <form action="{{ route('admin.vcategories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="tile-body">
                        <div class="form-group              ">
                            <label class="control-label" for="title">Category Name <span class="m-l-5 text-danger">*</span></label>
                            <input class="form-control @error('title') is-invalid @enderror" type="text" name="title" id="title" value="{{ old('title') }}" placeholder="Enter category name"/>
                            @error('title') {{ $message }} @enderror
                        </div>
                    </div>

                    <div class="tile-body">
                        <div class="form-group              ">
                            <label class="control-label" for="slug">Slug <span class="m-l-5 text-danger">*</span></label>
                            <input class="form-control @error('slug') is-invalid @enderror" type="text" name="slug" id="slug" value="{{ old('slug') }}" placeholder="Enter category name"/>
                            @error('slug') {{ $message }} @enderror
                        </div>
                    </div>
                    <div class="tile-footer mt-2">
                        <button class="btn btn-primary" type="submit"><i class="fa fa-fw    fa-lg fa-check-circle"></i>Save Category</button>   
                        &nbsp;&nbsp;&nbsp;
                        <a class="btn btn-secondary" href="{{ route('admin.vcategories.index') }}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <div class="tile">
                <h3 class="tile-title">Categories</h3>
                <table class="table table-hover table-bordered" id="sampleTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td>{{ $category->id }}</td>
                                <td>{{ $category->title }}</td>
                                <td>{{ $category->slug }}</td>
                                <td>
                                    <a href="{{ route('admin.vcategories.edit', $category->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> Edit</a>
                                    <form action="{{ route('admin.vcategories.destroy', $category->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this category?');"><i class="fa fa-trash"></i> Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection