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
        <div class="admin-preference-controls" aria-label="Display preferences">
            <button class="admin-preference-theme" id="themeToggle" type="button" data-ui-control>
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" />
                    <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" />
                </svg>
                <span class="admin-preference-theme-label">Switch to dark mode</span>
            </button>
            <label class="admin-preference-language">
                <span>Language</span>
                <select id="languageSelect" data-ui-control aria-label="Language">
                    <option value="en">English</option>
                    <option value="km">ខ្មែរ</option>
                </select>
            </label>
        </div>
        <button class="admin-icon-button" type="button" aria-label="Search" data-open-search
            aria-haspopup="dialog" aria-keyshortcuts="Control+K Meta+K">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path d="m16 16 4 4" />
            </svg>
        </button>
        <span class="admin-date">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="3" y="5" width="18" height="16" rx="2" />
                <path d="M16 3v4M8 3v4M3 10h18" />
            </svg>
            <time data-local-date="{{ now()->toIso8601String() }}">{{ now()->format('D, M j, Y') }}</time>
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

<dialog class="admin-search-dialog" id="adminSearchDialog" aria-labelledby="adminSearchTitle">
    <section class="admin-search-panel">
        <h2 class="admin-search-sr-only" id="adminSearchTitle">Search the store</h2>
        <form class="admin-search-form" id="adminSearchForm" action="{{ route('admin.search') }}" role="search">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path d="m16 16 4 4" />
            </svg>
            <label class="admin-search-sr-only" for="adminSearchInput">
                Search pages, products, and team members
            </label>
            <input id="adminSearchInput" type="search" name="q" placeholder="Search anything..."
                autocomplete="off" autocapitalize="off" spellcheck="false">
            <button type="button" id="closeAdminSearch" aria-label="Close search">Esc</button>
        </form>
        <p class="admin-search-status" id="adminSearchStatus" role="status" aria-live="polite">
            Search pages, products, and team members.
        </p>
        <div class="admin-search-results" id="adminSearchResults" aria-label="Search results"></div>
        <div class="admin-search-footer">Press Enter to open the first result <span>Esc to close</span></div>
    </section>
</dialog>
