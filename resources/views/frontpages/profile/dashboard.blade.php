@extends('frontpages.app')
@section('title', 'View Profile')
@section('content')
    <div class="container py-2 shadow rounded">
        <h2 class="mb-4">{{ $user->name }}'s Profile</h2>
        <p>View and manage your profile information.</p>


        <div class="row">
            @include('components.profileSidbar', ['active' => 'View Profile'])
            <div class="col-lg-9">

                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4 mb-md-0">
                            <div class="card-body text-center">
                                <img src="{{ asset('images/profiles/' . $user->profile_image) }}"
                                    alt="avatar" class="rounded-circle img-fluid" style="width: 150px;">
                                <h5 class="my-3">{{ $user->name }}</h5>
                                <p class="text-muted mb-1">{{ $user->title ?? 'Full Stack Developer' }}</p>
                                <p class="text-muted mb-4">{{ $user->location ?? 'Bay Area, San Francisco, CA' }}</p>
                                <div class="d-flex justify-content-center mb-2">
                                    <button type="button" data-mdb-button-init data-mdb-ripple-init
                                        class="btn btn-primary">Follow</button>
                                    <button type="button" data-mdb-button-init data-mdb-ripple-init
                                        class="btn btn-outline-primary ms-1">Message</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-4 mb-md-0">
                            <div class="card-body p-0">
                                <div class="p-3">
                                    <h5 class="mb-0">Social Links</h5>
                                </div>
                                <ul class="list-group list-group-flush rounded-3">
                                    @if ($user->facebook)
                                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                                            <i class="fab fa-facebook-f fa-lg" style="color: #3b5998;"></i>
                                            <a href="{{ $user->facebook }}" target="_blank"
                                                class="text-decoration-none">{{ $user->facebook }}</a>
                                        </li>
                                    @endif
                                    @if ($user->twitter)
                                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                                            <i class="fab fa-twitter fa-lg" style="color: #55acee;"></i>
                                            <a href="{{ $user->twitter }}" target="_blank"
                                                class="text-decoration-none">{{ $user->twitter }}</a>
                                        </li>
                                    @endif
                                    @if ($user->linkedin)
                                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                                            <i class="fab fa-linkedin fa-lg" style="color: #0077b5;"></i>
                                            <a href="{{ $user->linkedin }}" target="_blank"
                                                class="text-decoration-none">{{ $user->linkedin }}</a>
                                        </li>
                                    @endif
                                    @if ($user->instagram)
                                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                                            <i class="fab fa-instagram fa-lg" style="color: #e4405f;"></i>
                                            <a href="{{ $user->instagram }}" target="_blank"
                                                class="text-decoration-none">{{ $user->instagram }}</a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mb-4 mt-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-3">
                                <p class="mb-0">Full Name</p>
                            </div>
                            <div class="col-sm-9">
                                <p class="text-muted mb-0">{{ $user->name ?? 'John Smith' }}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3">
                                <p class="mb-0">Email</p>
                            </div>
                            <div class="col-sm-9">
                                <p class="text-muted mb-0">{{ $user->email ?? 'example@example.com' }}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3">
                                <p class="mb-0">Phone</p>
                            </div>
                            <div class="col-sm-9">
                                <p class="text-muted mb-0">{{ $user->phone ?? '(097) 234-5678' }}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3">
                                <p class="mb-0">Mobile</p>
                            </div>
                            <div class="col-sm-9">
                                <p class="text-muted mb-0">{{ $user->phone ?? '(098) 765-4321' }}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3">
                                <p class="mb-0">Address</p>
                            </div>
                            <div class="col-sm-9">
                                <p class="text-muted mb-0">{{ $user->address ?? '123 Main St, Anytown, USA' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>










































    </div>
@endsection
