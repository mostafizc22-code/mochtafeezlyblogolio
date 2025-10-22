@extends('admin.app')
@section('content')
@section('title', 'Admin - Header Settings')

    <h2>Header Settings</h2>
    <p>Use the form below to edit the header settings.</p>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('admin.settings.header.update') }}" method="POST" editenctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="siteTitle" class="form-label">Site Title</label>
                    <input type="text" class="form-control" id="siteTitle" value="{{ old('siteTitle', $settings['siteTitle'] ?? '') }}" name="siteTitle" required>
                </div>
                <div class="mb-3">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" class="form-control" id="location" value="{{ old('location', $settings['location'] ?? '') }}" name="location" required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Header Phone</label>
                    <input type="text" class="form-control" id="phone" value="{{ old('phone', $settings['phone'] ?? '') }}" name="phone" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Header Email</label>
                    <input type="text" class="form-control" id="email" value="{{ old('email', $settings['email'] ?? '') }}" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="post" class="form-label">Latest Post</label>
                    <input id="post" class="form-control" type="input" name="post" value="{{ old('post', $settings['post'] ?? '') }}">
                </div>

                <button type="submit" class="btn btn-success">Update Page</button>
            </form>
        </div>
    </div>


@endsection
