@extends('layouts.admin')

@section('page-title', 'Product Details')

@section('content')
    @php
        $productImages = $product->images ?? [];
        $productSpecifications = $product->specifications ?? [];
        $skuRecord = $product->skuRecord;
    @endphp

    @if (session('success'))
        <p class="product-detail-success" role="status">{{ session('success') }}</p>
    @endif

    <section class="admin-page-heading product-detail-heading" aria-labelledby="product-detail-title">
        <div>
            <div class="admin-eyebrow">Product management</div>
            <h1 id="product-detail-title">{{ $product->name ?? 'Product details' }}</h1>
            <p>Product ID: {{ $product->id ?? '—' }}</p>
        </div>
        <div class="product-detail-actions">
            <a class="product-detail-secondary" href="{{ route('products.index') }}">Back to products</a>
            <a class="product-detail-primary" href="{{ route('products.edit', $product->id) }}">Edit product</a>
        </div>
    </section>

    <div class="product-detail-layout">
        <section class="product-detail-card" aria-labelledby="product-info-title">
            <header><h2 id="product-info-title">Product Information</h2></header>
            <dl class="product-detail-grid">
                <div><dt>Product Name</dt><dd>{{ $product->name ?? '—' }}</dd></div>
                <div><dt>Status</dt><dd><span class="product-detail-status">{{ ucfirst($product->status ?? '—') }}</span></dd></div>
                <div><dt>Category</dt><dd>{{ $product->category->name ?? '—' }}</dd></div>
                <div><dt>Brand</dt><dd>{{ $product->brand->name ?? '—' }}</dd></div>
                <div><dt>Model</dt><dd>{{ $product->model ?? '—' }}</dd></div>
                <div><dt>Warranty Period</dt><dd>{{ $product->warranty_period ?? '—' }}</dd></div>
                <div><dt>Cost Price</dt><dd>{{ isset($product->cost_price) ? number_format((float) $product->cost_price, 2) : '—' }}</dd></div>
                <div><dt>Selling Price</dt><dd>{{ isset($product->selling_price) ? number_format((float) $product->selling_price, 2) : '—' }}</dd></div>
                <div class="product-detail-description"><dt>Description</dt><dd>{{ ($product->description ?? null) ?: 'No description provided.' }}</dd></div>
            </dl>
        </section>

        <section class="product-detail-card" aria-labelledby="product-images-heading">
            <header><h2 id="product-images-heading">Product Images</h2></header>
            @if (count($productImages))
                <div class="product-detail-image-list">
                    @foreach ($productImages as $image)
                        <figure>
                            <img src="{{ $image->image_url }}" alt="{{ $product->name ?? 'Product' }} image {{ $loop->iteration }}">
                            <figcaption>
                                <span>{{ ucfirst($image->image_type ?? 'image') }}</span>
                                <span>Order {{ $image->display_order ?? '—' }}</span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            @else
                <p class="product-detail-empty">No product images have been added.</p>
            @endif
        </section>

        <section class="product-detail-card" aria-labelledby="product-specifications-heading">
            <header><h2 id="product-specifications-heading">Product Specifications</h2></header>
            @if (count($productSpecifications))
                <dl class="product-specification-list">
                    @foreach ($productSpecifications as $specification)
                        <div>
                            <dt>{{ $specification->specification_name ?? '—' }}</dt>
                            <dd>{{ $specification->specification_value ?? '—' }}</dd>
                        </div>
                    @endforeach
                </dl>
            @else
                <p class="product-detail-empty">No specifications have been added.</p>
            @endif
        </section>

        <section class="product-detail-card" aria-labelledby="product-sku-heading">
            <header><h2 id="product-sku-heading">SKU Management</h2></header>
            <dl class="product-detail-grid product-detail-grid-three">
                <div><dt>SKU</dt><dd>{{ $skuRecord->sku ?? '—' }}</dd></div>
                <div><dt>Barcode</dt><dd>{{ $skuRecord->barcode ?? '—' }}</dd></div>
                <div><dt>SKU Status</dt><dd>{{ ucfirst($skuRecord->status ?? '—') }}</dd></div>
            </dl>
        </section>
    </div>
@endsection

@push('styles')
    <style>
        .product-detail-heading { align-items: center; }
        .product-detail-success {
            margin: 0 0 16px;
            border: 1px solid #bbf7d0;
            border-radius: 9px;
            padding: 12px 16px;
            background: #f0fdf4;
            color: #166534;
        }
        .product-detail-actions { display: flex; flex-wrap: wrap; gap: 9px; }
        .product-detail-primary, .product-detail-secondary {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--admin-line);
            border-radius: 8px;
            padding: 0 14px;
            background: #fff;
            color: #425466;
            font-weight: 800;
            text-decoration: none;
        }
        .product-detail-primary { border-color: var(--admin-primary); background: var(--admin-primary); color: #fff; }
        .product-detail-layout { display: grid; gap: 18px; }
        .product-detail-card {
            overflow: hidden;
            border: 1px solid var(--admin-line);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(23, 43, 58, .04);
        }
        .product-detail-card > header { padding: 18px 22px; border-bottom: 1px solid var(--admin-line); }
        .product-detail-card h2 { margin: 0; font-size: 16px; }
        .product-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            margin: 0;
            padding: 6px 22px;
        }
        .product-detail-grid > div, .product-specification-list > div {
            min-width: 0;
            padding: 14px 8px;
            border-bottom: 1px solid #edf1f3;
        }
        .product-detail-grid dt, .product-specification-list dt {
            margin-bottom: 5px;
            color: var(--admin-muted);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }
        .product-detail-grid dd, .product-specification-list dd {
            margin: 0;
            overflow-wrap: anywhere;
            color: var(--admin-ink);
            font-weight: 650;
        }
        .product-detail-description { grid-column: 1 / -1; }
        .product-detail-status { color: var(--admin-primary); }
        .product-detail-image-list { display: flex; flex-wrap: wrap; gap: 14px; padding: 20px 22px; }
        .product-detail-image-list figure {
            width: min(190px, 100%);
            margin: 0;
            overflow: hidden;
            border: 1px solid var(--admin-line);
            border-radius: 10px;
        }
        .product-detail-image-list img {
            display: block;
            width: 100%;
            height: 145px;
            object-fit: cover;
            background: #f4f7f8;
        }
        .product-detail-image-list figcaption {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            padding: 9px 10px;
            color: var(--admin-muted);
            font-size: 11px;
        }
        .product-detail-empty { margin: 0; padding: 20px 22px; color: var(--admin-muted); }
        .product-specification-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            margin: 0;
            padding: 6px 22px;
        }
        .product-detail-grid-three { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        @media (max-width: 700px) {
            .product-detail-heading { align-items: flex-start; gap: 16px; }
            .product-detail-grid, .product-specification-list, .product-detail-grid-three { grid-template-columns: 1fr; }
            .product-detail-description { grid-column: auto; }
        }
    </style>
@endpush