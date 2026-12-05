<nav class="dashboard-nav">
    <a class="brand-lockup" href="{{ route('dashboard') }}">
        <span class="brand-mark">L</span>
        <span>LFDL workspace</span>
    </a>

    <div class="dashboard-nav-label">Workspace</div>
    <div class="dashboard-links">
        <a class="dashboard-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
        @if (Auth::user()->isAdmin())
            <a class="dashboard-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Store operations</a>
        @endif
        <a class="dashboard-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">Profile settings</a>
        <a class="dashboard-link" href="{{ route('home') }}">Storefront</a>
    </div>

    <div class="dashboard-nav-footer">
        <div class="dashboard-user-name">{{ Auth::user()->name }}</div>
        <div class="dashboard-user-email">{{ Auth::user()->email }}</div>
        <form class="dashboard-logout" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Log out</button>
        </form>
    </div>
</nav>
