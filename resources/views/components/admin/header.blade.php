@if (request()->routeIs('dashboard'))
    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-toggle" id="menuToggle" type="button" aria-label="Open navigation"
                aria-expanded="false" aria-controls="sidebar"><svg class="icon">
                    <use href="#icon-menu"></use>
                </svg></button>
            <span class="crumb">Workspace</span><span class="crumb">/</span><span
                class="crumb-current">Dashboard</span>
        </div>
        <div class="topbar-actions">
            <span class="date-label"><svg class="icon">
                    <use href="#icon-calendar"></use>
                </svg>{{ now()->format('D, M j, Y') }}</span>
            <button class="icon-button" type="button" aria-label="Notifications"
                data-toast="You're all caught up on notifications."><svg class="icon">
                    <use href="#icon-bell"></use>
                </svg><span class="notification-dot"></span></button>
            <div class="profile" aria-label="Signed in as {{ auth()->user()->name }}">
                <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <div><span class="profile-name">{{ auth()->user()->name }}</span><span
                        class="profile-role">{{ auth()->user()->role ?? 'Store team' }}</span></div>
            </div>
        </div>
    </header>
@else
    <header class="admin-header">
        <div class="admin-header-left">
            <button class="admin-menu-toggle" id="menuToggle" type="button" aria-label="Open navigation"
                aria-expanded="false" aria-controls="sidebar">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <span class="admin-breadcrumb">Workspace</span>
            <span class="admin-breadcrumb" aria-hidden="true">/</span>
            <span class="admin-breadcrumb-current">@yield('page-title', 'Admin')</span>
        </div>
        <div class="admin-header-actions">
            <span class="admin-date">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="16" rx="2" />
                    <path d="M16 3v4M8 3v4M3 10h18" />
                </svg>
                {{ now()->format('D, M j, Y') }}
            </span>
            <button class="admin-icon-button" type="button" aria-label="Notifications"
                data-toast="You're all caught up on notifications.">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" />
                </svg>
                <span class="admin-notification-dot"></span>
            </button>
            <details class="admin-profile-menu">
                <summary class="admin-profile-trigger" aria-label="Admin profile menu">
                    <span class="admin-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="admin-profile-copy">
                        <span class="admin-profile-name">{{ auth()->user()->name }}</span>
                        <span class="admin-profile-role">{{ auth()->user()->role ?? 'Store team' }}</span>
                    </span>
                </summary>
                <div class="admin-profile-dropdown">
                    <div class="admin-profile-details">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ auth()->user()->email }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" data-confirm-logout>
                        @csrf
                        <button class="admin-profile-logout" type="submit">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M10 17l5-5-5-5M15 12H3" />
                                <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
                            </svg>
                            Sign out
                        </button>
                    </form>
                </div>
            </details>
        </div>
    </header>
@endif
