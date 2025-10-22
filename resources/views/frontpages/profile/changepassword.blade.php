@extends('frontpages.app')
@section('title', 'Change Password')
@section('content')
    <div class="container py-2 shadow rounded mb-5">
        <div class="row justify-content-center">
            <h2 class="mb-4">Change Password</h2>
            <p>Use the form below to update your password.</p>
            @include('components.profileSidbar', ['active' => 'Change Password'])
            <div class="col-9">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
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
                <form action="{{ route('profile.change_password.post') }}" method="POST" enctype="multipart/form-data">
                    @csrf


                    <div class="mb-3 col-6">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>

                    <div class="mb-3 col-6">
                        <label for="new_password" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                    </div>
                    
                    <div class="mb-3 col-6">
                        <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation"
                            required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </form>
            </div>

        </div>


    </div>

@endsection
