@extends('admin.app')
@section('content')
@section('title', 'Admin - Social Media Settings')

    <h2>Social Media Settings</h2>
    <p>Use the form below to edit the social media settings.</p>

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
            <form action="{{ route('admin.settings.social_media.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="facebook" class="form-label">Facebook</label>
                    <input type="text" class="form-control" id="facebook" value="{{ old('facebook', $settings['facebook'] ?? '') }}" name="facebook" required>
                </div>
                <div class="mb-3">
                    <label for="twitter" class="form-label">Twitter</label>
                    <input type="text" class="form-control" id="twitter" value="{{ old('twitter', $settings['twitter'] ?? '') }}" name="twitter" required>
                </div>
                <div class="mb-3">
                    <label for="instagram" class="form-label">Instagram</label>
                    <input type="text" class="form-control" id="instagram" value="{{ old('instagram', $settings['instagram'] ?? '') }}" name="instagram" required>
                </div>
                <div class="mb-3">
                    <label for="linkedin" class="form-label">LinkedIn</label>
                    <input type="text" class="form-control" id="linkedin" value="{{ old('linkedin', $settings['linkedin'] ?? '') }}" name="linkedin" required>
                </div>
                <div class="mb-3">
                    <label for="tiktok" class="form-label">Tiktok</label>
                    <input id="tiktok" class="form-control" type="input" name="tiktok" value="{{ old('tiktok', $settings['tiktok'] ?? '') }}">
                </div>

                <div class="mb-3">
                    <label for="google_map" class="form-label">Google Map Embed Code</label>
                    <textarea class="form-control" id="google_map" name="google_map" rows="4">{{ old('google_map', $settings['google_map'] ?? '') }}</textarea>
                </div>
                

                <button type="submit" class="btn btn-success">Update Setting</button>
            </form>
        </div>
    </div>


@endsection
