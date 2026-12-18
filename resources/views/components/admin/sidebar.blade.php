@unless (request()->routeIs('dashboard'))
    <svg xmlns="http://www.w3.org/2000/svg" style="position:absolute;width:0;height:0;overflow:hidden"
        aria-hidden="true" focusable="false">
        <symbol id="icon-store" viewBox="0 0 24 24">
            <path d="M3 10v10h18V10M2 4h20l-2 6H4L2 4Z" />
            <path d="M9 20v-6h6v6M4 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0" />
        </symbol>
        <symbol id="icon-grid" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1.5" />
            <rect x="14" y="3" width="7" height="7" rx="1.5" />
            <rect x="14" y="14" width="7" height="7" rx="1.5" />
            <rect x="3" y="14" width="7" height="7" rx="1.5" />
        </symbol>
        <symbol id="icon-shopping-bag" viewBox="0 0 24 24">
            <path d="M5 8h14l1 13H4L5 8Z" />
            <path d="M9 9V6a3 3 0 0 1 6 0v3" />
        </symbol>
        <symbol id="icon-box" viewBox="0 0 24 24">
            <path d="m12 3 9 5-9 5-9-5 9-5Z" />
            <path d="m3 8 9 5 9-5M3 8v9l9 5 9-5V8M12 13v9" />
        </symbol>
        <symbol id="icon-users" viewBox="0 0 24 24">
            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 8v6M23 11h-6" />
        </symbol>
        <symbol id="icon-chart" viewBox="0 0 24 24">
            <path d="M3 3v18h18" />
            <path d="m7 14 4-4 4 3 6-7" />
        </symbol>
        <symbol id="icon-credit-card" viewBox="0 0 24 24">
            <rect x="2" y="5" width="20" height="14" rx="2" />
            <path d="M2 10h20M6 15h3" />
        </symbol>
        <symbol id="icon-settings" viewBox="0 0 24 24">
            <path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z" />
            <path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.5.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.5-.9l-1.7.7-1.4-2.4 1.4-1.1a7 7 0 0 1 0-1.8l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.5-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.5.9l1.7-.7 1.4 2.4-1.4 1.1a7 7 0 0 1 0 1.8Z" />
        </symbol>
        <symbol id="icon-help" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9" />
            <path d="M9.6 9a2.5 2.5 0 1 1 4.6 1.4c-.9 1.2-2.2 1.5-2.2 3.1M12 17h.01" />
        </symbol>
        <symbol id="icon-logout" viewBox="0 0 24 24">
            <path d="M10 17l5-5-5-5M15 12H3" />
            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
        </symbol>
    </svg>
@endunless

<aside class="sidebar admin-sidebar" id="sidebar" aria-label="Main navigation">
    <a class="brand admin-brand" href="{{ route('dashboard') }}" aria-label="E-Store dashboard">
        <span class="brand-mark admin-brand-mark">
            <svg class="icon" aria-hidden="true"><use href="#icon-store"></use></svg>
        </span>
        <span class="brand-name admin-brand-name">e<span>store</span></span>
    </a>
    <div class="nav-caption admin-nav-caption">Workspace</div>
    <nav aria-label="Admin">
        <ul class="nav-list admin-nav-list">
            <li>
                <a class="nav-link admin-nav-link{{ request()->routeIs('dashboard') ? ' active' : '' }}"
                    href="{{ route('dashboard') }}"
                    @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                    <svg class="icon" aria-hidden="true"><use href="#icon-grid"></use></svg>Dashboard
                </a>
            </li>
            <li>
                <a class="nav-link admin-nav-link{{ request()->routeIs('orders.*') ? ' active' : '' }}"
                    href="{{ route('orders.index') }}"
                    @if (request()->routeIs('orders.*')) aria-current="page" @endif>
                    <svg class="icon" aria-hidden="true"><use href="#icon-shopping-bag"></use></svg>Orders
                </a>
            </li>
            <li>
                <a class="nav-link admin-nav-link{{ request()->routeIs('products.*') ? ' active' : '' }}"
                    href="{{ route('products.index') }}"
                    @if (request()->routeIs('products.*')) aria-current="page" @endif>
                    <svg class="icon" aria-hidden="true"><use href="#icon-box"></use></svg>Products
                </a>
            </li>
            <li>
                <a class="nav-link admin-nav-link{{ request()->routeIs('customers.*') ? ' active' : '' }}"
                    href="{{ route('customers.index') }}"
                    @if (request()->routeIs('customers.*')) aria-current="page" @endif>
                    <svg class="icon" aria-hidden="true"><use href="#icon-users"></use></svg>Customers
                </a>
            </li>
            <li>
                <a class="nav-link admin-nav-link{{ request()->routeIs('reports.*') ? ' active' : '' }}"
                    href="{{ route('reports.index') }}"
                    @if (request()->routeIs('reports.*')) aria-current="page" @endif>
                    <svg class="icon" aria-hidden="true"><use href="#icon-chart"></use></svg>Reports
                </a>
            </li>
            <li>
                <a class="nav-link admin-nav-link{{ request()->routeIs('payments.*') ? ' active' : '' }}"
                    href="{{ route('payments.index') }}"
                    @if (request()->routeIs('payments.*')) aria-current="page" @endif>
                    <svg class="icon" aria-hidden="true"><use href="#icon-credit-card"></use></svg>Payments
                </a>
            </li>
            <li>
                <a class="nav-link admin-nav-link{{ request()->routeIs('inventory.*') ? ' active' : '' }}"
                    href="{{ route('inventory.index') }}"
                    @if (request()->routeIs('inventory.*')) aria-current="page" @endif>
                    <svg class="icon" aria-hidden="true"><use href="#icon-box"></use></svg>Inventory
                </a>
            </li>
            <li>
                <a class="nav-link admin-nav-link{{ request()->routeIs('staff.*') ? ' active' : '' }}"
                    href="{{ route('staff.index') }}"
                    @if (request()->routeIs('staff.*')) aria-current="page" @endif>
                    <svg class="icon" aria-hidden="true"><use href="#icon-users"></use></svg>Staff
                </a>
            </li>
            <li>
                <a class="nav-link admin-nav-link{{ request()->routeIs('roles.*') ? ' active' : '' }}"
                    href="{{ route('roles.index') }}"
                    @if (request()->routeIs('roles.*')) aria-current="page" @endif>
                    <svg class="icon" aria-hidden="true"><use href="#icon-settings"></use></svg>Roles
                </a>
            </li>
        </ul>
    </nav>
    <div class="sidebar-bottom admin-sidebar-bottom">
        <div class="nav-caption admin-nav-caption">Preferences</div>
        <ul class="nav-list admin-nav-list">
            <li>
                <a class="nav-link admin-nav-link{{ request()->routeIs('settings.*') ? ' active' : '' }}"
                    href="{{ route('settings.index') }}"
                    @if (request()->routeIs('settings.*')) aria-current="page" @endif>
                    <svg class="icon" aria-hidden="true"><use href="#icon-settings"></use></svg>Settings
                </a>
            </li>
        </ul>
        <div class="help-card">
            <span class="help-icon">
                <svg class="icon" aria-hidden="true"><use href="#icon-help"></use></svg>
            </span>
            <strong>Need a hand?</strong>
            <p>Visit the help center for tips on managing your store.</p>
        </div>
        <div class="sidebar-user admin-sidebar-user">
            <span class="avatar admin-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <div class="sidebar-user-info admin-sidebar-user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ auth()->user()->role ?? 'Store team' }}</span>
            </div>
            <form class="logout-form" method="POST" action="{{ route('logout') }}" data-confirm-logout>
                @csrf
                <button class="icon-button admin-icon-button" type="submit" aria-label="Sign out" title="Sign out">
                    <svg class="icon" aria-hidden="true"><use href="#icon-logout"></use></svg>
                </button>
            </form>
        </div>
    </div>
</aside>

<dialog class="logout-dialog" id="logoutDialog" aria-labelledby="logoutDialogTitle"
    aria-describedby="logoutDialogDescription">
    <div class="logout-dialog-card" role="document">
        <div class="logout-dialog-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
                <path d="M10 17l5-5-5-5M15 12H3" />
                <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
            </svg>
        </div>
        <h2 id="logoutDialogTitle">Sign out?</h2>
        <p id="logoutDialogDescription">You’ll need to sign in again to continue managing your store.</p>
        <div class="logout-dialog-actions">
            <button class="logout-dialog-cancel" type="button" id="cancelLogout">Cancel</button>
            <button class="logout-dialog-confirm" type="button" id="confirmLogout">Sign out</button>
        </div>
    </div>
</dialog>
