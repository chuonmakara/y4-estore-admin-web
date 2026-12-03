@php
// Demonstration data: replace these arrays with database-backed values when integrating the dashboard.
$metrics = [
['label' => 'Total sales', 'value' => '$48,294', 'change' => '12.8%', 'direction' => 'up', 'comparison' => 'vs. last
month', 'icon' => 'icon-trending-up', 'tone' => 'teal'],
['label' => 'Total orders', 'value' => '1,284', 'change' => '8.2%', 'direction' => 'up', 'comparison' => 'vs. last
month', 'icon' => 'icon-shopping-bag', 'tone' => 'mint'],
['label' => 'Total customers', 'value' => '8,549', 'change' => '4.6%', 'direction' => 'up', 'comparison' => 'vs. last
month', 'icon' => 'icon-users', 'tone' => 'coral'],
['label' => 'Total products', 'value' => '642', 'change' => '2.1%', 'direction' => 'up', 'comparison' => 'vs. last
month', 'icon' => 'icon-box', 'tone' => 'violet'],
];

$orders = [
['id' => '#ORD-7842', 'customer' => 'Olivia Rhye', 'initials' => 'OR', 'color' => 'rose', 'email' =>
'olivia.rhye@example.com', 'date' => 'Dec 04, 2026', 'amount' => '$240.00', 'payment' => 'Paid', 'status' =>
'Completed'],
['id' => '#ORD-7841', 'customer' => 'Phoenix Baker', 'initials' => 'PB', 'color' => 'blue', 'email' =>
'phoenix.baker@example.com', 'date' => 'Dec 04, 2026', 'amount' => '$185.50', 'payment' => 'Paid', 'status' =>
'Processing'],
['id' => '#ORD-7840', 'customer' => 'Lana Steiner', 'initials' => 'LS', 'color' => 'amber', 'email' =>
'lana.steiner@example.com', 'date' => 'Dec 03, 2026', 'amount' => '$96.00', 'payment' => 'Pending', 'status' =>
'Pending'],
['id' => '#ORD-7839', 'customer' => 'Demi Wilkinson', 'initials' => 'DW', 'color' => 'violet', 'email' =>
'demi.wilkinson@example.com', 'date' => 'Dec 03, 2026', 'amount' => '$320.00', 'payment' => 'Paid', 'status' =>
'Completed'],
['id' => '#ORD-7838', 'customer' => 'Candice Wu', 'initials' => 'CW', 'color' => 'teal', 'email' =>
'candice.wu@example.com', 'date' => 'Dec 02, 2026', 'amount' => '$74.25', 'payment' => 'Refunded', 'status' =>
'Cancelled'],
];

$products = [
['name' => 'Minimalist Leather Tote', 'category' => 'Accessories', 'units' => '284', 'revenue' => '$14,200', 'art' =>
'tote'],
['name' => 'Everyday Ceramic Mug', 'category' => 'Home & Living', 'units' => '216', 'revenue' => '$5,184', 'art' =>
'mug'],
['name' => 'Classic Cotton Shirt', 'category' => 'Apparel', 'units' => '189', 'revenue' => '$9,450', 'art' => 'shirt'],
];
@endphp
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b7285">
    <title>Dashboard | E-Store Admin</title>
    <style>{!! file_get_contents(resource_path('views/admin/dashboard/styles.css')) !!}</style>
</head>

<body>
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
            <path
                d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.5.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.5-.9l-1.7.7-1.4-2.4 1.4-1.1a7 7 0 0 1 0-1.8l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.5-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.5.9l1.7-.7 1.4 2.4-1.4 1.1a7 7 0 0 1 0 1.8Z" />
        </symbol>
        <symbol id="icon-help" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9" />
            <path d="M9.6 9a2.5 2.5 0 1 1 4.6 1.4c-.9 1.2-2.2 1.5-2.2 3.1M12 17h.01" />
        </symbol>
        <symbol id="icon-trending-up" viewBox="0 0 24 24">
            <path d="m3 17 6-6 4 4 8-8" />
            <path d="M15 7h6v6" />
        </symbol>
        <symbol id="icon-calendar" viewBox="0 0 24 24">
            <rect x="3" y="5" width="18" height="16" rx="2" />
            <path d="M16 3v4M8 3v4M3 10h18" />
        </symbol>
        <symbol id="icon-bell" viewBox="0 0 24 24">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" />
        </symbol>
        <symbol id="icon-menu" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16" />
        </symbol>
        <symbol id="icon-arrow-right" viewBox="0 0 24 24">
            <path d="M5 12h14M13 6l6 6-6 6" />
        </symbol>
        <symbol id="icon-plus" viewBox="0 0 24 24">
            <path d="M12 5v14M5 12h14" />
        </symbol>
        <symbol id="icon-clipboard" viewBox="0 0 24 24">
            <rect x="5" y="4" width="14" height="17" rx="2" />
            <path d="M9 4.5h6a1.5 1.5 0 0 0-1.5-1.5h-3A1.5 1.5 0 0 0 9 4.5ZM9 11h6M9 15h6" />
        </symbol>
        <symbol id="icon-more" viewBox="0 0 24 24">
            <circle cx="5" cy="12" r="1" />
            <circle cx="12" cy="12" r="1" />
            <circle cx="19" cy="12" r="1" />
        </symbol>
        <symbol id="icon-logout" viewBox="0 0 24 24">
            <path d="M10 17l5-5-5-5M15 12H3" />
            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
        </symbol>
        <symbol id="icon-check" viewBox="0 0 24 24">
            <path d="m5 12 4 4L19 6" />
        </symbol>
        <symbol id="icon-tote" viewBox="0 0 24 24">
            <path d="M4 8h16l-1 13H5L4 8Z" />
            <path d="M8 9V6a4 4 0 0 1 8 0v3" />
        </symbol>
        <symbol id="icon-mug" viewBox="0 0 24 24">
            <path d="M5 7h12v10a4 4 0 0 1-4 4H9a4 4 0 0 1-4-4V7Z" />
            <path d="M17 9h2a2 2 0 1 1 0 4h-2M8 3v2M12 3v2" />
        </symbol>
        <symbol id="icon-shirt" viewBox="0 0 24 24">
            <path d="m8 4 4 2 4-2 5 3-2 4-3-1v10H8V10l-3 1-2-4 5-3Z" />
            <path d="m8 4 4 4 4-4" />
        </symbol>
    </svg>

    <div class="app-shell">
        <aside class="sidebar" id="sidebar" aria-label="Main navigation">
            <a class="brand" href="#" aria-label="E-Store home">
                <span class="brand-mark"><svg class="icon">
                        <use href="#icon-store"></use>
                    </svg></span>
                <span class="brand-name">e<span>store</span></span>
            </a>
            <div class="nav-caption">Workspace</div>
            <nav aria-label="Admin">
                <ul class="nav-list">
                    <li><a class="nav-link active" href="#" aria-current="page"><svg class="icon">
                                <use href="#icon-grid"></use>
                            </svg>Dashboard</a></li>
                    <li><a class="nav-link" href="#" data-demo="Orders"><svg class="icon">
                                <use href="#icon-shopping-bag"></use>
                            </svg>Orders</a></li>
                    <li><a class="nav-link" href="#" data-demo="Products"><svg class="icon">
                                <use href="#icon-box"></use>
                            </svg>Products</a></li>
                    <li><a class="nav-link" href="#" data-demo="Customers"><svg class="icon">
                                <use href="#icon-users"></use>
                            </svg>Customers</a></li>
                    <li><a class="nav-link" href="#" data-demo="Reports"><svg class="icon">
                                <use href="#icon-chart"></use>
                            </svg>Reports</a></li>
                    <li><a class="nav-link" href="#" data-demo="Payments"><svg class="icon">
                                <use href="#icon-credit-card"></use>
                            </svg>Payments</a></li>
                </ul>
            </nav>
            <div class="sidebar-bottom">
                <div class="nav-caption">Preferences</div>
                <ul class="nav-list">
                    <li><a class="nav-link" href="#" data-demo="Settings"><svg class="icon">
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
                    <form class="logout-form" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="icon-button" type="submit" aria-label="Sign out" title="Sign out">
                            <svg class="icon"><use href="#icon-logout"></use></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>
        <main class="main">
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
            <div class="content">
                <section class="page-heading" aria-labelledby="page-title">
                    <div>
                        <div class="eyebrow">Store overview</div>
                        <h1 id="page-title">Dashboard</h1>
                        <p class="welcome">Welcome back, {{ auth()->user()->name }}! Here's what's happening with your store.</p>
                    </div>
                    <div class="sample-note"><svg class="icon">
                            <use href="#icon-help"></use>
                        </svg>Demo data · Not live</div>
                </section>

                <section class="stats-grid" aria-label="Store performance summary">
                    @foreach ($metrics as $metric)
                    <article class="card stat-card">
                        <div class="stat-top"><span class="stat-label">{{ $metric['label'] }}</span><span
                                class="stat-icon tone-{{ $metric['tone'] }}"><svg class="icon">
                                    <use href="#{{ $metric['icon'] }}"></use>
                                </svg></span></div>
                        <div class="stat-value">{{ $metric['value'] }}</div>
                        <div class="stat-foot"><span class="change"><svg class="icon">
                                    <use href="#icon-trending-up"></use>
                                </svg>{{ $metric['change'] }}</span><span>{{ $metric['comparison'] }}</span></div>
                    </article>
                    @endforeach
                </section>

                <div class="dashboard-grid">
                    <section class="card panel" aria-labelledby="sales-heading">
                        <div class="panel-header">
                            <div>
                                <h2 class="panel-title" id="sales-heading">Sales overview</h2>
                                <p class="panel-subtitle">Track your store's performance over time</p>
                            </div>
                            <div class="filter-tabs" role="group" aria-label="Sales chart time period">
                                <button class="filter-button" type="button" data-period="today"
                                    aria-pressed="false">Today</button>
                                <button class="filter-button" type="button" data-period="week"
                                    aria-pressed="false">Week</button>
                                <button class="filter-button" type="button" data-period="month"
                                    aria-pressed="true">Month</button>
                                <button class="filter-button" type="button" data-period="year"
                                    aria-pressed="false">Year</button>
                            </div>
                        </div>
                        <div class="chart-summary"><span class="chart-total" id="chartTotal">$48,294</span><span
                                class="chart-growth"><svg class="icon">
                                    <use href="#icon-trending-up"></use>
                                </svg><span id="chartGrowth">12.8%</span></span></div>
                        <div class="chart-caption">Revenue for selected period</div>
                        <div class="chart-wrap">
                            <svg class="sales-chart" id="salesChart" viewBox="0 0 720 230" role="img"
                                aria-labelledby="chartTitle chartDescription">
                                <title id="chartTitle">Sales revenue trend</title>
                                <desc id="chartDescription">Revenue trend for the selected time period. Select a filter
                                    to update the chart.</desc>
                                <defs>
                                    <linearGradient id="salesGradient" x1="0" x2="0" y1="0" y2="1">
                                        <stop offset="0%" stop-color="#0b7285" stop-opacity=".18" />
                                        <stop offset="100%" stop-color="#0b7285" stop-opacity="0" />
                                    </linearGradient>
                                </defs>
                                <g id="chartGrid"></g>
                                <path id="chartArea" class="chart-area"></path>
                                <path id="chartLine" class="chart-line"></path>
                                <g id="chartPoints"></g>
                                <g id="chartLabels"></g>
                            </svg>
                        </div>
                        <div class="chart-footer"><span class="chart-legend"><i
                                    class="legend-dot"></i>Revenue</span><span class="chart-period" id="chartPeriod">Dec
                                1 – Dec 31, 2026</span></div>
                    </section>

                    <section class="card panel" aria-labelledby="products-heading">
                        <div class="panel-header">
                            <div>
                                <h2 class="panel-title" id="products-heading">Top-selling products</h2>
                                <p class="panel-subtitle">Your best performers this month</p>
                            </div><span class="section-kicker">Top 3</span>
                        </div>
                        <div class="product-list">
                            @foreach ($products as $product)
                            <div class="product-row">
                                <span class="product-art art-{{ $product['art'] }}"><svg class="icon">
                                        <use href="#icon-{{ $product['art'] }}"></use>
                                    </svg></span>
                                <div class="product-details"><strong>{{ $product['name'] }}</strong><span>{{
                                        $product['category'] }} · {{ $product['units'] }} sold</span></div>
                                <div class="product-sales"><strong>{{ $product['revenue']
                                        }}</strong><span>revenue</span></div>
                            </div>
                            @endforeach
                        </div>
                        <button class="panel-link" type="button"
                            data-toast="Product analytics is for demonstration only.">View product analytics <svg
                                class="icon">
                                <use href="#icon-arrow-right"></use>
                            </svg></button>
                    </section>
                </div>

                <section class="card panel inventory-panel" aria-labelledby="inventory-heading">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title" id="inventory-heading">Inventory summary</h2>
                            <p class="panel-subtitle">Current stock levels across your catalog</p>
                        </div><button class="panel-link" type="button"
                            data-toast="Inventory management is for demonstration only.">Manage stock <svg class="icon">
                                <use href="#icon-arrow-right"></use>
                            </svg></button>
                    </div>
                    <div class="inventory-grid">
                        <div class="inventory-item">
                            <div class="inventory-top"><i class="inventory-indicator indicator-total"></i>Total products
                            </div>
                            <div class="inventory-number">642</div>
                        </div>
                        <div class="inventory-item">
                            <div class="inventory-top"><i class="inventory-indicator indicator-stock"></i>In stock</div>
                            <div class="inventory-number">584</div>
                        </div>
                        <div class="inventory-item">
                            <div class="inventory-top"><i class="inventory-indicator indicator-low"></i>Low stock</div>
                            <div class="inventory-number">42</div>
                        </div>
                        <div class="inventory-item">
                            <div class="inventory-top"><i class="inventory-indicator indicator-out"></i>Out of stock
                            </div>
                            <div class="inventory-number">16</div>
                        </div>
                    </div>
                </section>

                <div class="lower-grid">
                    <section class="card orders-panel" aria-labelledby="orders-heading">
                        <div class="panel-header">
                            <div>
                                <h2 class="panel-title" id="orders-heading">Recent orders</h2>
                                <p class="panel-subtitle">A quick look at your latest customer orders</p>
                            </div><button class="panel-link" type="button"
                                data-toast="Order management is for demonstration only.">View all orders <svg
                                    class="icon">
                                    <use href="#icon-arrow-right"></use>
                                </svg></button>
                        </div>
                        <div class="orders-scroll" role="region"
                            aria-label="Recent orders, scroll horizontally to see all columns" tabindex="0">
                            <table class="orders-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Order</th>
                                        <th scope="col">Customer</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Amount</th>
                                        <th scope="col">Payment</th>
                                        <th scope="col">Status</th>
                                        <th scope="col"><span class="sr-only">Action</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $order)
                                    <tr>
                                        <td class="order-id">{{ $order['id'] }}</td>
                                        <td class="customer-cell"><span class="customer-avatar {{ $order['color'] }}"
                                                aria-hidden="true">{{ $order['initials'] }}</span><span
                                                class="customer-name" title="{{ $order['email'] }}">{{
                                                $order['customer'] }}</span></td>
                                        <td>{{ $order['date'] }}</td>
                                        <td><strong>{{ $order['amount'] }}</strong></td>
                                        <td><span class="status status-{{ strtolower($order['payment']) }}">{{
                                                $order['payment'] }}</span></td>
                                        <td><span class="status status-{{ strtolower($order['status']) }}">{{
                                                $order['status'] }}</span></td>
                                        <td><button class="row-action" type="button"
                                                aria-label="View order {{ $order['id'] }}"
                                                data-toast="Order details are for demonstration only."><svg
                                                    class="icon">
                                                    <use href="#icon-more"></use>
                                                </svg></button></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section class="card customer-panel" aria-labelledby="customer-heading">
                        <div class="panel-header">
                            <div>
                                <h2 class="panel-title" id="customer-heading">Customer insights</h2>
                                <p class="panel-subtitle">Your customer base at a glance</p>
                            </div><span class="stat-icon tone-mint"><svg class="icon">
                                    <use href="#icon-users"></use>
                                </svg></span>
                        </div>
                        <div class="customer-total-wrap">
                            <div class="customer-total">8,549</div>
                            <div class="customer-change"><svg class="icon">
                                    <use href="#icon-trending-up"></use>
                                </svg>4.6% growth this month</div>
                        </div>
                        <div class="customer-breakdown">
                            <div class="customer-stat"><span class="customer-stat-label"><i></i>Total
                                    customers</span><strong>8,549</strong>
                                <div class="progress-track">
                                    <div class="progress-fill" style="width:100%"></div>
                                </div>
                            </div>
                            <div class="customer-stat"><span class="customer-stat-label"><i class="new-dot"></i>New
                                    customers</span><strong>1,284</strong>
                                <div class="progress-track">
                                    <div class="progress-fill new-fill" style="width:38%"></div>
                                </div>
                            </div>
                            <div class="customer-stat"><span class="customer-stat-label"><i
                                        class="return-dot"></i>Returning customers</span><strong>3,762</strong>
                                <div class="progress-track">
                                    <div class="progress-fill return-fill" style="width:68%"></div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <section class="card quick-actions" aria-labelledby="actions-heading">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title" id="actions-heading">Quick actions</h2>
                            <p class="panel-subtitle">Shortcuts to common store tasks</p>
                        </div>
                    </div>
                    <div class="actions-grid">
                        <button class="quick-action" type="button"
                            data-toast="Add product is a demonstration action."><span class="quick-action-icon"><svg
                                    class="icon">
                                    <use href="#icon-plus"></use>
                                </svg></span><strong>Add product</strong></button>
                        <button class="quick-action" type="button"
                            data-toast="Inventory management is a demonstration action."><span
                                class="quick-action-icon"><svg class="icon">
                                    <use href="#icon-box"></use>
                                </svg></span><strong>Manage inventory</strong></button>
                        <button class="quick-action" type="button" data-toast="Orders is a demonstration action."><span
                                class="quick-action-icon"><svg class="icon">
                                    <use href="#icon-clipboard"></use>
                                </svg></span><strong>View orders</strong></button>
                        <button class="quick-action" type="button" data-toast="Reports is a demonstration action."><span
                                class="quick-action-icon"><svg class="icon">
                                    <use href="#icon-chart"></use>
                                </svg></span><strong>View reports</strong></button>
                    </div>
                </section>
            </div>
        </main>
    </div>
    <div class="toast" id="toast" role="status" aria-live="polite"><svg class="icon">
            <use href="#icon-check"></use>
        </svg><span id="toastMessage"></span></div>
    <script>{!! file_get_contents(resource_path('views/admin/dashboard/scripts.js')) !!}</script>
</body>

</html>