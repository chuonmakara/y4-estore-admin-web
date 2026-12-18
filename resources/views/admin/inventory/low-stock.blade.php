@extends('layouts.admin')

@section('page-title', 'Low Stock Alerts')

@section('content')
    <section class="admin-page-heading inventory-heading" aria-labelledby="low-stock-title">
        <div>
            <div class="admin-eyebrow">Inventory management</div>
            <h1 id="low-stock-title">Low Stock Alert</h1>
            <p>Review products that require restocking.</p>
        </div>
    </section>

    <nav class="inventory-tabs" aria-label="Inventory sections">
        <a href="{{ route('inventory.index') }}">Stock Management</a>
        <a href="{{ route('inventory.stock-in') }}">Stock In</a>
        <a href="{{ route('inventory.stock-out') }}">Stock Out</a>
        <a class="active" href="{{ route('inventory.low-stock') }}" aria-current="page">Low Stock Alert</a>
    </nav>

    <section class="inventory-panel" aria-label="Low stock alert table">
        <div class="inventory-panel-header">
            <div><h2>Active alerts</h2><p>{{ count($alerts) }} {{ count($alerts) === 1 ? 'product' : 'products' }} below minimum stock</p></div>
        </div>
        <div class="inventory-table-wrap">
            <table class="inventory-table">
                <thead><tr><th>Product ID</th><th>Current Stock</th><th>Minimum Stock</th><th>Alert Status</th><th>Created Date</th></tr></thead>
                <tbody>
                    @forelse ($alerts as $alert)
                        <tr><td><strong>{{ $alert['product_id'] }}</strong><span class="inventory-product-name">{{ $alert['name'] }}</span></td><td><span class="stock-value low">{{ $alert['current'] }}</span></td><td>{{ $alert['minimum'] }}</td><td><span class="alert-badge {{ strtolower($alert['status']) }}">{{ $alert['status'] }}</span></td><td>{{ $alert['created'] }}</td></tr>
                    @empty
                        <tr><td colspan="5">No low-stock products. Alerts appear when available stock falls below the minimum.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection