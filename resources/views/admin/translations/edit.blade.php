@extends('admin.app')
@section('content')
@section('title', 'Admin - View/Edit Translation')

<h2>View/Edit Translation</h2>
<p>Use the form below to view or edit the translation.</p>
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
        <form action="{{ route('admin.translations.update', $translation->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="key" class="form-label">Key</label>
                <input type="text" class="form-control" id="key" name="key" value="{{ $translation->key }}" required>
            </div>
            <div class="mb-3">
                <label for="locale" class="form-label">Locale</label>
                <input type="text" class="form-control" id="locale" name="locale" value="{{ $translation->locale }}" required>
            </div>
            <div class="mb-3">
                <label for="value" class="form-label">Value</label>
                <textarea class="form-control" id="value" name="value" rows="5" required>{{ $translation->value }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update Translation</button>
    </div>
</div>

@endsection
