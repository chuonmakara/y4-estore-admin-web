@extends('layouts.admin')

@section('page-title', 'Stock In')

@section('content')
    <section class="admin-page-heading inventory-heading" aria-labelledby="stock-in-title">
        <div>
            <div class="admin-eyebrow">Inventory management</div>
            <h1 id="stock-in-title">Stock In / Out</h1>
            <p>Review incoming and outgoing inventory movements.</p>
        </div>
    </section>

    <nav class="inventory-tabs" aria-label="Inventory sections">
        <a href="{{ route('inventory.index') }}">Stock Management</a>
        <a class="active" href="{{ route('inventory.stock-in') }}" aria-current="page">Stock In</a>
        <a href="{{ route('inventory.stock-out') }}">Stock Out</a>
        <a href="{{ route('inventory.low-stock') }}">Low Stock Alert</a>
    </nav>

    <section class="inventory-panel" aria-label="Stock in movements">
        <div class="inventory-panel-header">
            <div><h2>Stock in movements</h2><p>Products received into inventory</p></div>
        </div>
        <div class="inventory-table-wrap">
            <table class="inventory-table">
                <thead><tr><th>Movement ID</th><th>Product ID</th><th>Movement Type</th><th>Quantity</th><th>Reason</th><th>Staff ID</th><th>Movement Date</th></tr></thead>
                <tbody>
                    @foreach ($movements as $movement)
                        <tr><td><strong>{{ $movement['id'] }}</strong></td><td>{{ $movement['product_id'] }}</td><td><span class="movement-badge in">{{ $movement['type'] }}</span></td><td>+{{ $movement['quantity'] }}</td><td>{{ $movement['reason'] }}</td><td>{{ $movement['staff_id'] }}</td><td>{{ $movement['date'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection