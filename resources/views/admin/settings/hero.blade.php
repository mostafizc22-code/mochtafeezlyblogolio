@extends('admin.app')

  <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
  <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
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
            <form action="{{ route('admin.settings.hero.update') }}" method="POST" editenctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="headline" class="form-label">Headline text</label>
                    <input type="text" class="form-control" id="headline" value="{{ old('headline', $settings['headline'] ?? '') }}" name="headline" required>
                </div>
                <div class="mb-3">
                    <label for="boldtext" class="form-label">Bold Text eg: name</label>
                    <input type="text" class="form-control" id="boldtext" value="{{ old('boldtext', $settings['boldtext'] ?? '') }}" name="boldtext" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <input type="text" class="form-control" id="description" value="{{ old('description', $settings['description'] ?? '') }}" name="description" required>
                </div>
                <div class="mb-3">
                    <label for="buttonfirsttitle" class="form-label">Button 1 Text</label>
                    <input type="text" class="form-control" id="buttonfirsttitle" value="{{ old('buttonfirsttitle', $settings['buttonfirsttitle'] ?? '') }}" name="buttonfirsttitle" required>
                </div>
                <div class="mb-3">
                    <label for="buttonsecondtitle" class="form-label">Button 2 Text</label>
                    <input id="buttonsecondtitle" class="form-control" type="input" name="buttonsecondtitle" value="{{ old('buttonsecondtitle', $settings['buttonsecondtitle'] ?? '') }}">
                </div>
                <div class="mb-3">
                    <label for="buttonfirstlink" class="form-label">Button 1 Link</label>
                    <input type="text" class="form-control" id="buttonfirstlink" value="{{ old('buttonfirstlink', $settings['buttonfirstlink'] ?? '') }}" name="buttonfirstlink" required>
                </div>
                <div class="mb-3">
                    <label for="buttonsecondlink" class="form-label">Button 2 Link</label>
                    <input id="buttonsecondlink" class="form-control" type="input" name="buttonsecondlink" value="{{ old('buttonsecondlink', $settings['buttonsecondlink'] ?? '') }}">
                </div>

                <div class="mb-3">
                    <label for="heroimage" class="form-label">Hero Image</label>
                    <input type="file" class="form-control" id="heroimage" name="heroimage">
                    @if (!empty($settings['heroimage']))
                        <img src="{{ asset('images/settings/' . $settings['heroimage']) }}" alt="Hero Image" class="img-fluid mt-2" style="max-height: 150px;">
                    @endif
                </div>

                <button type="submit" class="btn btn-success">Update Settings</button>
            </form>
        </div>
    </div>


@endsection
