@if (request()->routeIs('dashboard'))
    <aside class="sidebar" id="sidebar" aria-label="Main navigation">
        <a class="brand" href="{{ route('dashboard') }}" aria-label="E-Store dashboard">
            <span class="brand-mark">
                <svg class="icon">
                    <use href="#icon-store"></use>
                </svg>
            </span>
            <span class="brand-name">e<span>store</span></span>
        </a>
        <div class="nav-caption">Workspace</div>
        <nav aria-label="Admin">
            <ul class="nav-list">
                <li><a class="nav-link active" href="{{ route('dashboard') }}" aria-current="page"><svg class="icon">
                            <use href="#icon-grid"></use>
                        </svg>Dashboard</a></li>
                <li><a class="nav-link" href="{{ route('orders.index') }}" data-demo="Orders"><svg class="icon">
                            <use href="#icon-shopping-bag"></use>
                        </svg>Orders</a></li>
                <li><a class="nav-link" href="{{ route('products.index') }}" data-demo="Products"><svg class="icon">
                            <use href="#icon-box"></use>
                        </svg>Products</a></li>
                <li><a class="nav-link" href="{{ route('customers.index') }}" data-demo="Customers"><svg class="icon">
                            <use href="#icon-users"></use>
                        </svg>Customers</a></li>
                <li><a class="nav-link" href="{{ route('reports.index') }}" data-demo="Reports"><svg class="icon">
                            <use href="#icon-chart"></use>
                        </svg>Reports</a></li>
                <li><a class="nav-link" href="{{ route('payments.index') }}" data-demo="Payments"><svg class="icon">
                            <use href="#icon-credit-card"></use>
                        </svg>Payments</a></li>
                <li><a class="nav-link" href="{{ route('inventory.index') }}" data-demo="Inventory"><svg class="icon">
                            <use href="#icon-box"></use>
                        </svg>Inventory</a></li>
                <li><a class="nav-link" href="{{ route('staff.index') }}" data-demo="Staff"><svg class="icon">
                            <use href="#icon-users"></use>
                        </svg>Staff</a></li>
                <li><a class="nav-link" href="{{ route('roles.index') }}" data-demo="Roles"><svg class="icon">
                            <use href="#icon-settings"></use>
                        </svg>Roles</a></li>
            </ul>
        </nav>
        <div class="sidebar-bottom">
            <div class="nav-caption">Preferences</div>
            <ul class="nav-list">
                <li><a class="nav-link" href="{{ route('settings.index') }}" data-demo="Settings"><svg class="icon">
                            <use href="#icon-settings"></use>
                        </svg>Settings</a></li>
            </ul>
            <div class="help-card">
                <span class="help-icon"><svg class="icon">
                        <use href="#icon-help"></use>
                    </svg></span>
                <strong>Need a hand?</strong>
                <p>Visit the help center for tips on managing your store.</p>
            </div>
            <div class="sidebar-user">
                <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <div class="sidebar-user-info"><strong>{{ auth()->user()->name }}</strong><span>{{ auth()->user()->role ?? 'Store team' }}</span></div>
                <form class="logout-form" method="POST" action="{{ route('logout') }}" data-confirm-logout>
                    @csrf
                    <button class="icon-button" type="submit" aria-label="Sign out" title="Sign out">
                        <svg class="icon"><use href="#icon-logout"></use></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>
@else
    <aside class="admin-sidebar" id="sidebar" aria-label="Main navigation">
        <a class="admin-brand" href="{{ route('dashboard') }}" aria-label="E-Store Admin dashboard">
            <span class="admin-brand-mark">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 10v10h18V10M2 4h20l-2 6H4L2 4Z" />
                    <path d="M9 20v-6h6v6M4 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0" />
                </svg>
            </span>
            <span class="admin-brand-name">e<span>store</span></span>
        </a>
        <div class="admin-nav-caption">Workspace</div>
        <nav aria-label="Admin">
            <ul class="admin-nav-list">
                <li>
                    <a class="admin-nav-link{{ request()->routeIs('dashboard') ? ' active' : '' }}"
                        href="{{ route('dashboard') }}"
                        @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1.5" />
                            <rect x="14" y="3" width="7" height="7" rx="1.5" />
                            <rect x="14" y="14" width="7" height="7" rx="1.5" />
                            <rect x="3" y="14" width="7" height="7" rx="1.5" />
                        </svg>
                        Dashboard
                    </a>
                </li>
                @foreach ([
                    'Products' => 'products.index',
                    'Inventory' => 'inventory.index',
                    'Orders' => 'orders.index',
                    'Customers' => 'customers.index',
                    'Payments' => 'payments.index',
                    'Reports' => 'reports.index',
                    'Staff' => 'staff.index',
                    'Roles' => 'roles.index',
                    'Settings' => 'settings.index',
                ] as $label => $routeName)
                    @if (\Illuminate\Support\Facades\Route::has($routeName))
                        <li>
                            <a class="admin-nav-link{{ request()->routeIs(str_replace('.index', '.*', $routeName)) ? ' active' : '' }}"
                                href="{{ route($routeName) }}"
                                @if (request()->routeIs(str_replace('.index', '.*', $routeName))) aria-current="page" @endif>
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="8" />
                                </svg>
                                {{ $label }}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>
        <div class="admin-sidebar-bottom">
            <div class="admin-nav-caption">Account</div>
            <div class="admin-sidebar-user">
                <span class="admin-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <div class="admin-sidebar-user-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->role ?? 'Store team' }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" data-confirm-logout>
                    @csrf
                    <button class="admin-icon-button" type="submit" aria-label="Sign out" title="Sign out">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M10 17l5-5-5-5M15 12H3" />
                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>
@endif
