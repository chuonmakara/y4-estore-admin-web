@extends('layouts.admin')

@section('page-title', 'Stock Out')

@section('content')
    <section class="admin-page-heading inventory-heading" aria-labelledby="stock-out-title">
        <div>
            <div class="admin-eyebrow">Inventory management</div>
            <h1 id="stock-out-title">Stock Out</h1>
            <p>Record shipments, damages, and other stock reductions.</p>
        </div>
    </section>

    @if (session('success'))
        <p class="inventory-feedback inventory-feedback-success" role="status">{{ session('success') }}</p>
    @endif

    <nav class="inventory-tabs" aria-label="Inventory sections">
        <a href="{{ route('inventory.index') }}">Stock Management</a>
        <a href="{{ route('inventory.stock-in') }}">Stock In</a>
        <a class="active" href="{{ route('inventory.stock-out') }}" aria-current="page">Stock Out</a>
        <a href="{{ route('inventory.low-stock') }}">Low Stock Alert</a>
    </nav>

    <section class="inventory-panel" aria-label="Stock out movements">
        <div class="inventory-panel-header">
            <div>
                <h2>Remove stock</h2>
                <p>Stock-out quantities cannot exceed available stock.</p>
            </div>
        </div>
        <div class="inventory-entry-panel">
            @if ($inventories->isNotEmpty())
                <form class="inventory-entry-form inventory-movement-form" method="POST"
                    action="{{ route('inventory.stock-out.store') }}">
                    @csrf
                    <label>
                        Product
                        <select name="product_id" required>
                            <option value="">Select a product</option>
                            @foreach ($inventories as $inventory)
                                <option value="{{ $inventory->product_id }}"
                                    @selected(old('product_id') == $inventory->product_id)>
                                    {{ $inventory->product->name }} ({{ $inventory->quantity - $inventory->reserved_quantity }} available)
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')<span class="inventory-field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>
                        Quantity removed
                        <input type="number" name="quantity" min="1" step="1" value="{{ old('quantity') }}" required>
                        @error('quantity')<span class="inventory-field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>
                        Reason
                        <input type="text" name="reason" maxlength="255" value="{{ old('reason') }}"
                            placeholder="e.g. Customer order" required>
                        @error('reason')<span class="inventory-field-error">{{ $message }}</span>@enderror
                    </label>
                    <button class="inventory-button" type="submit">Record stock out</button>
                </form>
            @else
                <p class="inventory-form-hint">
                    Add opening stock from Stock Management before recording a stock-out movement.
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
                        <th>Movement ID</th>
                        <th>Product</th>
                        <th>Movement Type</th>
                        <th>Quantity</th>
                        <th>Reason</th>
                        <th>Recorded By</th>
                        <th>Movement Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movements as $movement)
                        <tr>
                            <td><strong>{{ $movement['id'] }}</strong></td>
                            <td>
                                <strong>{{ $movement['product_name'] }}</strong>
                                <span class="inventory-product-name">Product ID: {{ $movement['product_id'] }}</span>
                            </td>
                            <td><span class="movement-badge out">{{ $movement['type'] }}</span></td>
                            <td>-{{ $movement['quantity'] }}</td>
                            <td>{{ $movement['reason'] }}</td>
                            <td>{{ $movement['staff'] }}</td>
                            <td>{{ $movement['date'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7">No stock-out movements have been recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
