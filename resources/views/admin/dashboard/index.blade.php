@extends('layouts.admin')

@section('page-title', 'Dashboard')

@php
$metricGroups = [
    [
        'title' => 'Sales Overview',
        'description' => 'Sales and revenue totals for the selected date range.',
        'metrics' => ['Total Sales', 'Total Revenue', 'Total Orders', 'Sales Date'],
    ],
    [
        'title' => 'Customer Statistics',
        'description' => 'Customer counts and recent customer activity.',
        'metrics' => ['Total Customers', 'Active Customers', 'New Customers'],
    ],
    [
        'title' => 'Inventory Statistics',
        'description' => 'Product and stock availability across your catalog.',
        'metrics' => ['Total Products', 'Available Stock', 'Low Stock Products'],
    ],
    [
        'title' => 'Order Statistics',
        'description' => 'Order counts grouped by their current status.',
        'metrics' => [
            'Pending Orders',
            'Confirmed Orders',
            'Preparing Orders',
            'Shipped Orders',
            'Completed Orders',
            'Cancelled Orders',
        ],
    ],
];
@endphp

@section('icon-sprite')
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
        <symbol id="icon-menu" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16" />
        </symbol>
        <symbol id="icon-calendar" viewBox="0 0 24 24">
            <rect x="3" y="5" width="18" height="16" rx="2" />
            <path d="M16 3v4M8 3v4M3 10h18" />
        </symbol>
        <symbol id="icon-bell" viewBox="0 0 24 24">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" />
        </symbol>
        <symbol id="icon-logout" viewBox="0 0 24 24">
            <path d="M10 17l5-5-5-5M15 12H3" />
            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
        </symbol>
        <symbol id="icon-check" viewBox="0 0 24 24">
            <path d="m5 12 4 4L19 6" />
        </symbol>
    </svg>
@endsection

@section('content')
    <section class="page-heading" aria-labelledby="page-title">
        <div>
            <div class="eyebrow">Store overview</div>
            <h1 id="page-title">Dashboard</h1>
            <p class="welcome">Welcome back, {{ auth()->user()->name }}. Here is your store at a glance.</p>
        </div>
        <span class="data-status">Partial data</span>
    </section>

    <p class="data-source-note" role="status">
        Product counts use live records. Stock metrics appear after opening stock is entered. Sales, customer, and
        order metrics remain unavailable until their data sources are connected.
    </p>

    <div class="metric-groups">
        @foreach ($metricGroups as $group)
            <section class="card metric-group" aria-labelledby="metric-group-{{ $loop->index }}">
                <header class="metric-group-header">
                    <h2 id="metric-group-{{ $loop->index }}">{{ $group['title'] }}</h2>
                    <p>{{ $group['description'] }}</p>
                </header>
                <dl class="metric-list">
                    @foreach ($group['metrics'] as $metric)
                        <div class="metric-item">
                            <dt>{{ $metric }}</dt>
                            <dd>{{ isset($dashboardMetrics[$metric]) ? number_format($dashboardMetrics[$metric]) : 'Unavailable' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        @endforeach
    </div>
@endsection

@push('scripts')
    <script>{!! file_get_contents(resource_path('views/admin/dashboard/scripts.js')) !!}</script>
@endpush
