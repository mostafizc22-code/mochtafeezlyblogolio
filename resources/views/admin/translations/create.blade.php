@extends('admin.app')
@section('content')
@section('title', 'Admin - Create new Translation')

<h2>Create New Translation</h2>
<p>Use the form below to create a new translation.</p>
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
    <div class="col-md-6">
        <form action="{{ route('admin.translations.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="key" class="form-label">Key</label>
                <input type="text" class="form-control" id="key" name="key" required>
            </div>
            <div class="mb-3">
                <label for="locale" class="form-label">Locale</label>
                <input type="text" class="form-control" id="locale" name="locale" required>
            </div>
            <div class="mb-3">
                <label for="value" class="form-label">Value</label>
                <textarea class="form-control" id="value" name="value" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Create Translation</button>
    </div>
</div>

@endsection
