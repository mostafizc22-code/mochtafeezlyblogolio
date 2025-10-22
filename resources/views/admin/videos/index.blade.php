create list of the video which is for admin panel edit link delete link with thumbnail
@extends('admin.app')
@section('title', 'Videos List')
@section('content')
    <div class="container mt-4">
        <div class="col-12">
            <h2>Videos List</h2>
            <p>Below is a list of all videos. You can edit or delete any video.</p>
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Thumbnail</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($videos as $video)
                        <tr>
                            <td>{{ $video->id }}</td>
                            <td>{{ $video->title }}</td>
                            <td>{{ $video->description }}</td>
                            <td>
                                @if ($video->thumbnail)
                                    <img src="{{ asset('storage/' . $video->thumbnail) }}" alt="Thumbnail" width="100">
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.videos.edit', $video->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('admin.videos.destroy', $video->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this video?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
        </div>
    </div>
    @endsection
