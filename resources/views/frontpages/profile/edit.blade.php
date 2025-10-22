@extends('frontpages.app')
@section('title', 'Edit Profile')
@section('content')
    <div class="container py-2 shadow rounded mb-5">
        <div class="row justify-content-center">
            <h2 class="mb-4">Edit Profile</h2>
            <p>Use the form below to update your profile information.</p>
            @include('components.profileSidbar', ['active' => 'Edit Profile'])
            <div class="col-5">

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username"
                            value="{{ old('name', $user->username) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone"
                            value="{{ old('phone', $user->phone) }}">
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" class="form-control" id="address" name="address"
                            value="{{ old('address', $user->address) }}">
                    </div>
                    <div class="mb-3">
                        <label for="country" class="form-label">Country</label>
                        <input type="text" class="form-control" id="country" name="country"
                            value="{{ old('country', $user->country) }}">
                    </div>
            </div>
            <div class="col-4">
                <div class="mb-3">
                    <label for="facebook" class="form-label">Facebook</label>
                    <input type="url" class="form-control" id="facebook" name="facebook"
                        value="{{ old('facebook', $user->facebook) }}">
                </div>
                <div class="mb-3">
                    <label for="twitter" class="form-label">Twitter</label>
                    <input type="url" class="form-control" id="twitter" name="twitter"
                        value="{{ old('twitter', $user->twitter) }}">
                </div>
                <div class="mb-3">
                    <label for="linkedin" class="form-label">LinkedIn</label>
                    <input type="url" class="form-control" id="linkedin" name="linkedin"
                        value="{{ old('linkedin', $user->linkedin) }}">
                </div>
                <div class="mb-3">
                    <label for="instagram" class="form-label">Instagram</label>
                    <input type="url" class="form-control" id="instagram" name="instagram"
                        value="{{ old('instagram', $user->instagram) }}">
                </div>
                <div class="mb-3">
                    <label for="profile_image" class="form-label">Profile Picture</label>
                    <input type="file" class="form-control" id="profile_image" name="profile_image">
                    @if ($user->profile_image)
                        <img src="{{ asset('images/profiles/' . $user->profile_image) }}" alt="Profile Picture"
                            class="img-thumbnail mt-2" width="150">
                    @endif
                </div>
                <button type="submit" class="btn btn-primary">Update Profile</button>
                </form>
            </div>

        </div>
    </div>
@endsection
