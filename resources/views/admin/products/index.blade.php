@extends('layouts.admin')

@section('page-title', 'Products')

@section('content')
@php
$productRows = $products ?? [];
$productCount = method_exists($productRows, 'total') ? $productRows->total() : count($productRows);
@endphp

<section class="admin-page-heading product-list-heading" aria-labelledby="products-title">
    <div>
        <div class="admin-eyebrow">Product management</div>
        <h1 id="products-title">Products</h1>
        <p>Manage product details, pricing, categories, brands, and SKUs.</p>
    </div>
    <div class="product-list-heading-actions">
        <a class="product-list-secondary" href="{{ route('catalog.index') }}">Manage categories &amp; brands</a>
        <a class="product-list-primary" href="{{ route('products.create') }}">+ Add product</a>
    </div>
</section>

@if (session('success'))
    <p class="product-list-success" role="status">{{ session('success') }}</p>
@endif

<section class="product-list-card" aria-label="Product list">
    <div class="product-list-toolbar">
        <div>
            <h2>Product catalog</h2>
            <p>{{ $productCount }} {{ $productCount === 1 ? 'product' : 'products' }}</p>
        </div>
    </div>

    @if (count($productRows))
    <div class="product-table-wrap">
        <table class="product-table">
            <thead>
                <tr>
                    <th scope="col">Product</th>
                    <th scope="col">Category</th>
                    <th scope="col">Brand</th>
                    <th scope="col">Model</th>
                    <th scope="col">Selling price</th>
                    <th scope="col">SKU</th>
                    <th scope="col">Status</th>
                    <th scope="col"><span class="product-sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productRows as $product)
                @php
                $status = strtolower($product->status ?? 'inactive');
                $thumbnail = $product->images->firstWhere('image_type', 'thumbnail')
                    ?? $product->images->firstWhere('image_type', 'main')
                    ?? $product->images->first();
                @endphp
                <tr>
                    <td>
                        <div class="product-table-item">
                            <div class="product-table-thumbnail">
                                @if ($thumbnail)
                                    <img src="{{ $thumbnail->image_url }}"
                                        alt="{{ $product->name ?? 'Product' }} thumbnail" loading="lazy" decoding="async">
                                @else
                                    <svg class="product-table-no-image" viewBox="0 0 24 24" aria-label="No image available">
                                        <rect x="3" y="3" width="18" height="18" rx="3" />
                                        <circle cx="8.5" cy="8.5" r="1.5" />
                                        <path d="m21 15-5-5L5 21" />
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <div class="product-table-name">{{ $product->name ?? 'Unnamed product' }}</div>
                                <div class="product-table-id">ID: {{ $product->id ?? '—' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $product->category->name ?? '—' }}</td>
                    <td>{{ $product->brand->name ?? '—' }}</td>
                    <td>{{ $product->model ?? '—' }}</td>
                    <td>{{ isset($product->selling_price) ? number_format((float) $product->selling_price, 2) : '—' }}
                    </td>
                    <td>{{ $product->skuRecord->sku ?? '—' }}</td>
                    <td><span class="product-status product-status-{{ $status }}">{{ ucfirst($status) }}</span></td>
                    <td class="product-actions">
                        <a href="{{ route('products.show', $product->id) }}">View</a>
                        <a href="{{ route('products.edit', $product->id) }}">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="product-list-empty">
        <div class="product-list-empty-icon" aria-hidden="true">+</div>
        <h3>No products yet</h3>
        <p>Your product catalog will appear here when product records are connected.</p>
        <a href="{{ route('products.create') }}">Create your first product</a>
    </div>
    @endif
    @if (method_exists($productRows, 'links') && $productRows->hasPages())
        <div class="product-list-pagination">{{ $productRows->links() }}</div>
    @endif
</section>
@endsection

@push('styles')
<style>
    .product-list-heading {
        align-items: center;
    }

    .product-list-primary,
    .product-list-empty a {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--admin-primary);
        border-radius: 8px;
        padding: 0 16px;
        background: var(--admin-primary);
        color: #fff;
        font-weight: 800;
        text-decoration: none;
    }

    .product-list-heading-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .product-list-secondary {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--admin-line);
        border-radius: 8px;
        padding: 0 16px;
        background: #fff;
        color: var(--admin-ink);
        font-weight: 750;
        text-decoration: none;
    }

    .product-list-primary:hover,
    .product-list-empty a:hover {
        background: var(--admin-primary-dark);
    }

    .product-list-card {
        overflow: hidden;
        border: 1px solid var(--admin-line);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(23, 43, 58, .04);
    }

    .product-list-success {
        margin: 0 0 16px;
        border: 1px solid #bbf7d0;
        border-radius: 9px;
        padding: 12px 16px;
        background: #f0fdf4;
        color: #166534;
    }

    .product-list-toolbar {
        padding: 20px 22px;
        border-bottom: 1px solid var(--admin-line);
    }

    .product-list-toolbar h2 {
        margin: 0;
        font-size: 17px;
    }

    .product-list-toolbar p {
        margin: 5px 0 0;
        color: var(--admin-muted);
        font-size: 13px;
    }

    .product-table-wrap {
        overflow-x: auto;
    }

    .product-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        white-space: nowrap;
    }

    .product-table th,
    .product-table td {
        padding: 14px 18px;
        border-bottom: 1px solid #edf1f3;
    }

    .product-table th {
        background: #f8fafb;
        color: #647583;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
    }

    .product-table td {
        color: #425466;
        font-size: 13px;
    }

    .product-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .product-table-name {
        color: var(--admin-ink);
        font-weight: 800;
    }

    .product-table-item {
        display: flex;
        min-width: 210px;
        align-items: center;
        gap: 12px;
    }

    .product-table-thumbnail {
        display: grid;
        width: 52px;
        height: 52px;
        flex: 0 0 auto;
        overflow: hidden;
        place-items: center;
        border: 1px solid #e8edf1;
        border-radius: 9px;
        background: #f8fafb;
    }

    .product-table-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-table-no-image {
        width: 22px;
        height: 22px;
        fill: none;
        stroke: #a0acb7;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-width: 1.5;
    }

    .product-table-id {
        margin-top: 4px;
        color: var(--admin-muted);
        font-size: 11px;
    }

    .product-status {
        display: inline-flex;
        border-radius: 999px;
        padding: 5px 9px;
        background: #eef2f4;
        color: #65737d;
        font-size: 11px;
        font-weight: 800;
    }

    .product-status-active {
        background: #e8f7ef;
        color: #197447;
    }

    .product-status-inactive {
        background: #fff2e5;
        color: #a45b0b;
    }

    .product-actions {
        text-align: right;
    }

    .product-actions a {
        margin-left: 12px;
        color: var(--admin-primary);
        font-weight: 800;
        text-decoration: none;
    }

    .product-list-pagination {
        padding: 14px 18px;
        border-top: 1px solid #edf1f3;
    }

    .product-actions-unavailable {
        color: var(--admin-muted);
        font-size: 12px;
    }

    .product-list-empty {
        display: grid;
        min-height: 320px;
        place-items: center;
        align-content: center;
        padding: 30px;
        text-align: center;
    }

    .product-list-empty-icon {
        display: grid;
        width: 54px;
        height: 54px;
        place-items: center;
        border-radius: 16px;
        background: #eaf5f6;
        color: var(--admin-primary);
        font-size: 27px;
    }

    .product-list-empty h3 {
        margin: 15px 0 6px;
        font-size: 17px;
    }

    .product-list-empty p {
        margin: 0 0 18px;
        color: var(--admin-muted);
    }

    .product-sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        clip-path: inset(50%);
    }

    @media (max-width: 700px) {
        .product-list-heading {
            align-items: flex-start;
            gap: 16px;
        }
    }
</style>
@endpush