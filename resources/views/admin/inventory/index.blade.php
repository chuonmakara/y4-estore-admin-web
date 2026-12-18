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

    @if (session('success'))
        <p class="inventory-feedback inventory-feedback-success" role="status">{{ session('success') }}</p>
    @endif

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
                <p>{{ count($stocks) }} {{ count($stocks) === 1 ? 'product' : 'products' }} tracked</p>
            </div>
            <label class="inventory-search">
                <span class="sr-only">Search inventory</span>
                <input type="search" placeholder="Search product..." data-inventory-search>
            </label>
        </div>
        <div class="inventory-entry-panel">
            <h2>Add opening stock</h2>
            @if ($products->isNotEmpty())
                <form class="inventory-entry-form" method="POST" action="{{ route('inventory.store') }}">
                    @csrf
                    <label>
                        Product
                        <select name="product_id" required>
                            <option value="">Select a product</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>
                                    {{ $product->name }} (ID: {{ $product->id }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')<span class="inventory-field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>
                        Quantity
                        <input type="number" name="quantity" min="0" step="1" value="{{ old('quantity', 0) }}" required>
                        @error('quantity')<span class="inventory-field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>
                        Reserved stock
                        <input type="number" name="reserved_quantity" min="0" step="1"
                            value="{{ old('reserved_quantity', 0) }}" required>
                        @error('reserved_quantity')<span class="inventory-field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>
                        Minimum stock
                        <input type="number" name="minimum_quantity" min="0" step="1"
                            value="{{ old('minimum_quantity', 0) }}" required>
                        @error('minimum_quantity')<span class="inventory-field-error">{{ $message }}</span>@enderror
                    </label>
                    <button class="inventory-button" type="submit">Save opening stock</button>
                </form>
            @else
                <p class="inventory-form-hint">
                    {{ count($stocks) ? 'All products already have stock records.' : 'Create a product before adding its opening stock.' }}
                </p>
            @endif
            @if ($errors->any())
                <p class="inventory-feedback inventory-feedback-error" role="alert">{{ $errors->first() }}</p>
            @endif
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
                    @forelse ($stocks as $stock)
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
                    @empty
                        <tr><td colspan="6">No stock records yet. Add opening stock for a product to get started.</td></tr>
                    @endforelse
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