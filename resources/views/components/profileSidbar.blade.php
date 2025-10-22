<div class="col-3">
    <div class="list-group">
        <a href="{{ route('profile.show') }}" class="list-group-item list-group-item-action {{ request()->is('profile') || request()->is('dashboard') ? 'active' : '' }}">
            View Profile
        </a>
        <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action {{ request()->is('profile/edit') ? 'active' : '' }}">
            Edit Profile
        </a>
        <a href="{{ route('profile.change_password') }}" class="list-group-item list-group-item-action {{ request()->is('profile/change-password') ? 'active' : '' }}">
            Change Password
        </a>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="list-group-item list-group-item-action">
                Logout
            </button>
        </form>
    </div>
</div>
