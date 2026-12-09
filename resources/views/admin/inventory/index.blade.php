@extends('layouts.admin')

@section('page-title', 'Inventory')

@section('content')
    <section class="admin-page-heading inventory-heading" aria-labelledby="inventory-title">
        <div>
            <div class="admin-eyebrow">Inventory management</div>
            <h1 id="inventory-title">Stock Management</h1>
            <p>Monitor product quantities and stock availability.</p>
        </div>
        <div class="inventory-actions">
            <a class="inventory-button inventory-button-secondary" href="{{ route('inventory.stock-in') }}">Stock in</a>
            <a class="inventory-button" href="{{ route('inventory.stock-out') }}">Record stock out</a>
        </div>
    </section>

    <nav class="inventory-tabs" aria-label="Inventory sections">
        <a class="active" href="{{ route('inventory.index') }}" aria-current="page">Stock Management</a>
        <a href="{{ route('inventory.stock-in') }}">Stock In</a>
        <a href="{{ route('inventory.stock-out') }}">Stock Out</a>
        <a href="{{ route('inventory.low-stock') }}">Low Stock Alert</a>
    </nav>

    <section class="inventory-panel" aria-label="Stock management table">
        <div class="inventory-panel-header">
            <div>
                <h2>Product stock</h2>
                <p>{{ count($stocks) }} products</p>
            </div>
            <label class="inventory-search">
                <span class="sr-only">Search inventory</span>
                <input type="search" placeholder="Search product..." data-inventory-search>
            </label>
        </div>
        <div class="inventory-table-wrap">
            <table class="inventory-table">
                <thead>
                    <tr>
                        <th>Product ID</th>
                        <th>Quantity</th>
                        <th>Available Stock</th>
                        <th>Reserved Stock</th>
                        <th>Minimum Stock</th>
                        <th>Updated Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($stocks as $stock)
                        <tr data-inventory-row>
                            <td>
                                <strong>{{ $stock['product_id'] }}</strong>
                                <span class="inventory-product-name">{{ $stock['name'] }}</span>
                            </td>
                            <td>{{ $stock['quantity'] }}</td>
                            <td><span class="stock-value">{{ $stock['available'] }}</span></td>
                            <td>{{ $stock['reserved'] }}</td>
                            <td>{{ $stock['minimum'] }}</td>
                            <td>{{ $stock['updated'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelector('[data-inventory-search]')?.addEventListener('input', function () {
            const query = this.value.trim().toLowerCase();
            document.querySelectorAll('[data-inventory-row]').forEach(function (row) {
                row.hidden = !row.textContent.toLowerCase().includes(query);
            });
        });
    </script>
@endpush