list of the portfolio for admin
@extends('admin.app')
@section('title', 'Portfolio List')
@section('content')
    <div class="container mt-5">
        <h2 class="mb-4">Portfolio List</h2>
        <a href="{{ route('admin.portfolio.create') }}" class="btn btn-success mb-3">Add New Portfolio</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($portfolios as $portfolio)
                    <tr>
                        <td>{{ $portfolio->id }}</td>
                        <td>{{ $portfolio->title }}</td>    
                        <td>{{ $portfolio->category }}</td>
                        <td>
                            @if ($portfolio->image_path)
                                <img src="{{ asset($portfolio->image_path) }}" alt="{{ $portfolio->title }}" width="100">
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.portfolio.edit', $portfolio->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.portfolio.destroy', $portfolio->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection