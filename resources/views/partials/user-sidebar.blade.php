{{-- resources/views/partials/user-sidebar.blade.php --}}
<div class="list-group">
    <a href="{{ route('user.dashboard') }}" class="list-group-item list-group-item-action {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
    </a>

    <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
        <i class="fas fa-user me-2"></i> Profile
    </a>

    <a href="{{ route('user.register_info.create') }}" class="list-group-item list-group-item-action {{ request()->routeIs('user.register_info.create') ? 'active' : '' }}">
        <i class="fas fa-pencil-alt me-2"></i> Complete Registration
    </a>
</div>
