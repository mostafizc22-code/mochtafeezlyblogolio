@extends('admin.app')

@section('content')
@section('title', 'Admin - Dashboard')

<h2>Dashboard</h2>
<p>Welcome to the admin dashboard!</p>
<div class="row">
    <div class="col-md-6">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">User Info</div>
            <div class="card-body">
                <h5 class="card-title">Logged in as: {{ Auth::user()->name }}</h5>
                <p class="card-text">Email: {{ Auth::user()->email }}</p>

            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Statistics</div>
            <div class="card-body">
                <h5 class="card-title">Total Users: 100</h5>
                <p class="card-text">Active Users: 80</p>
            </div>
        </div>
    </div>
</div>

</div>
</div>
 
@endsection
