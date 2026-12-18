@extends('layouts.admin')

@section('page-title', 'Create Product')

@section('content')
@php
    $selectedCategoryId = old('category_id');
    $selectedBrandId = old('brand_id');
    $selectedCategory = $categories->firstWhere('id', (int) $selectedCategoryId);
@endphp
<section class="admin-page-heading product-page-heading" aria-labelledby="product-create-title">
    <div>
        <div class="admin-eyebrow">Product management</div>
        <h1 id="product-create-title">Create Product</h1>
        <p>Add product details, media, specifications, and SKU information.</p>
    </div>
    <a class="product-secondary-button" href="{{ route('products.index') }}">Cancel</a>
</section>

<form class="product-create-form" action="{{ route('products.store') }}" method="post">
    @csrf
    @if ($errors->any())
        <div class="product-form-errors" role="alert">
            <strong>Please correct the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="product-form-card" aria-labelledby="product-information-title">
        <header class="product-card-header">
            <div>
                <span class="product-card-kicker">01</span>
                <h2 id="product-information-title">Product Information</h2>
            </div>
        </header>

        <div class="product-grid">
            <div class="product-field product-field-wide">
                <label for="product-name">Product Name <span>*</span></label>
                <input id="product-name" name="name" type="text" value="{{ old('name') }}"
                    placeholder="Enter product name" required>
            </div>

            <div class="product-field" data-category-brand-picker>
                <label for="category-id">Category <span>*</span></label>
                <select id="category-id" name="category_id" data-category-select required>
                    <option value="">Select a category</option>
                    @foreach ($categories ?? [] as $category)
                    <option value="{{ $category->id }}" @selected((string) $selectedCategoryId === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
                @if ($categories->isEmpty())
                    <a class="product-field-hint" href="{{ route('catalog.index') }}">Add your first category</a>
                @endif
                <label for="brand-id">Brand</label>
                <select id="brand-id" name="brand_id" data-brand-select
                    data-brand-options="{{ json_encode($brandOptionsByCategory) }}"
                    data-selected-brand="{{ $selectedBrandId }}"
                    @disabled(!$selectedCategory || $selectedCategory->brands->isEmpty())>
                    <option value="">
                        {{ !$selectedCategory ? 'Select a category first' : ($selectedCategory->brands->isEmpty() ? 'No brands available' : 'Select a brand (optional)') }}
                    </option>
                    @foreach ($selectedCategory?->brands ?? [] as $brand)
                        <option value="{{ $brand->id }}" @selected((string) $selectedBrandId === (string) $brand->id)>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
                <span class="product-field-hint" data-brand-message role="status" aria-live="polite">
                    {{ $selectedCategory && $selectedCategory->brands->isEmpty() ? 'No brands available for this category.' : '' }}
                </span>
            </div>

            <div class="product-field">
                <label for="model">Model</label>
                <input id="model" name="model" type="text" value="{{ old('model') }}" placeholder="Enter model">
            </div>

            <div class="product-field">
                <label for="warranty-period">Warranty Period</label>
                <input id="warranty-period" name="warranty_period" type="text" value="{{ old('warranty_period') }}"
                    placeholder="Example: 12 months">
            </div>

            <div class="product-field">
                <label for="cost-price">Cost Price <span>*</span></label>
                <input id="cost-price" name="cost_price" type="number" min="0" step="0.01"
                    value="{{ old('cost_price') }}" placeholder="0.00" required>
            </div>

            <div class="product-field">
                <label for="selling-price">Selling Price <span>*</span></label>
                <input id="selling-price" name="selling_price" type="number" min="0" step="0.01"
                    value="{{ old('selling_price') }}" placeholder="0.00" required>
            </div>

            <div class="product-field">
                <label for="status">Status <span>*</span></label>
                <select id="status" name="status" required>
                    <option value="active" @selected(old('status', 'active' )==='active' )>Active</option>
                    <option value="inactive" @selected(old('status')==='inactive' )>Inactive</option>
                </select>
            </div>

            <div class="product-field product-field-wide">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="5"
                    placeholder="Describe the product, key features, and included items">{{ old('description') }}</textarea>
            </div>
        </div>
    </section>

    <section class="product-form-card" aria-labelledby="product-images-title">
        <header class="product-card-header">
            <div>
                <span class="product-card-kicker">02</span>
                <h2 id="product-images-title">Product Images</h2>
            </div>
            <button class="product-text-button" type="button" id="add-image-row">+ Add image</button>
        </header>

        <div class="product-repeatable" id="image-rows">
            <div class="product-image-row">
                <div class="product-field">
                    <label>Image URL</label>
                    <input name="images[0][image_url]" type="url" placeholder="https://example.com/image.jpg">
                </div>
                <div class="product-field">
                    <label>Image Type</label>
                    <select name="images[0][image_type]">
                        <option value="main">Main</option>
                        <option value="gallery">Gallery</option>
                        <option value="thumbnail">Thumbnail</option>
                    </select>
                </div>
                <div class="product-field product-field-small">
                    <label>Display Order</label>
                    <input name="images[0][display_order]" type="number" min="0" value="0">
                </div>
                <button class="product-remove-button" type="button" aria-label="Remove image" disabled>&times;</button>
            </div>
        </div>
    </section>

    <section class="product-form-card" aria-labelledby="product-specifications-title">
        <header class="product-card-header">
            <div>
                <span class="product-card-kicker">03</span>
                <h2 id="product-specifications-title">Product Specifications</h2>
            </div>
            <button class="product-text-button" type="button" id="add-specification-row">+ Add specification</button>
        </header>

        <div class="product-repeatable" id="specification-rows">
            <div class="product-specification-row">
                <div class="product-field">
                    <label>Specification Name</label>
                    <input name="specifications[0][name]" type="text" placeholder="Example: Screen size">
                </div>
                <div class="product-field">
                    <label>Specification Value</label>
                    <input name="specifications[0][value]" type="text" placeholder="Example: 6.5 inches">
                </div>
                <button class="product-remove-button" type="button" aria-label="Remove specification"
                    disabled>&times;</button>
            </div>
        </div>
    </section>

    <section class="product-form-card" aria-labelledby="sku-management-title">
        <header class="product-card-header">
            <div>
                <span class="product-card-kicker">04</span>
                <h2 id="sku-management-title">SKU Management</h2>
            </div>
        </header>

        <div class="product-grid product-grid-three">
            <div class="product-field">
                <label for="sku">SKU <span>*</span></label>
                <input id="sku" name="sku" type="text" value="{{ old('sku') }}" placeholder="Enter SKU" required>
            </div>
            <div class="product-field">
                <label for="barcode">Barcode</label>
                <input id="barcode" name="barcode" type="text" value="{{ old('barcode') }}" placeholder="Enter barcode">
            </div>
            <div class="product-field">
                <label for="sku-status">SKU Status <span>*</span></label>
                <select id="sku-status" name="sku_status" required>
                    <option value="active" @selected(old('sku_status', 'active' )==='active' )>Active</option>
                    <option value="inactive" @selected(old('sku_status')==='inactive' )>Inactive</option>
                </select>
            </div>
        </div>
    </section>

    <div class="product-form-actions">
        <a class="product-secondary-button" href="{{ route('products.index') }}">Cancel</a>
        <button class="product-primary-button" type="submit">Create Product</button>
    </div>
</form>
@endsection

@push('styles')
<style>
    .product-page-heading {
        align-items: center;
    }

    .product-create-form {
        display: grid;
        gap: 18px;
    }

    .product-form-card {
        border: 1px solid var(--admin-line);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(23, 43, 58, .04);
    }

    .product-form-errors {
        border: 1px solid #fecaca;
        border-radius: 10px;
        padding: 14px 18px;
        background: #fff1f2;
        color: #9f1239;
    }

    .product-form-errors ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    .product-card-header {
        display: flex;
        min-height: 72px;
        align-items: center;
        justify-content: space-between;
        padding: 16px 22px;
        border-bottom: 1px solid var(--admin-line);
    }

    .product-card-header>div {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .product-card-header h2 {
        margin: 0;
        font-size: 17px;
    }

    .product-card-kicker {
        display: grid;
        width: 32px;
        height: 32px;
        place-items: center;
        border-radius: 9px;
        background: #eaf5f6;
        color: var(--admin-primary);
        font-size: 11px;
        font-weight: 800;
    }

    .product-grid,
    .product-repeatable {
        padding: 22px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .product-grid-three {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .product-field-wide {
        grid-column: 1 / -1;
    }

    .product-field {
        display: grid;
        align-content: start;
        gap: 8px;
    }

    .product-field label {
        color: #425466;
        font-size: 13px;
        font-weight: 700;
    }

    .product-field label span {
        color: #dc3545;
    }

    .product-field-hint {
        color: var(--admin-primary);
        font-size: 11px;
        text-decoration: none;
    }

    .product-field-hint:hover {
        text-decoration: underline;
    }

    .product-field input,
    .product-field select,
    .product-field textarea {
        width: 100%;
        border: 1px solid #d8e1e5;
        border-radius: 8px;
        background: #fff;
        color: var(--admin-ink);
        font: inherit;
        outline: none;
        transition: border-color .16s ease, box-shadow .16s ease;
    }

    .product-field input,
    .product-field select {
        height: 42px;
        padding: 0 12px;
    }

    .product-field textarea {
        resize: vertical;
        min-height: 112px;
        padding: 11px 12px;
    }

    .product-field input:focus,
    .product-field select:focus,
    .product-field textarea:focus {
        border-color: var(--admin-primary);
        box-shadow: 0 0 0 3px rgba(11, 114, 133, .11);
    }

    .product-repeatable {
        display: grid;
        gap: 12px;
    }

    .product-image-row,
    .product-specification-row {
        display: grid;
        align-items: end;
        gap: 12px;
    }

    .product-image-row {
        grid-template-columns: minmax(220px, 1.8fr) minmax(140px, .8fr) 120px 36px;
    }

    .product-specification-row {
        grid-template-columns: minmax(180px, 1fr) minmax(180px, 1fr) 36px;
    }

    .product-remove-button {
        display: grid;
        width: 36px;
        height: 42px;
        place-items: center;
        border: 1px solid #e3eaed;
        border-radius: 8px;
        background: #fff;
        color: #a3adb4;
        cursor: pointer;
    }

    .product-remove-button:not(:disabled):hover {
        border-color: #fecaca;
        background: #fff1f2;
        color: #dc3545;
    }

    .product-remove-button:disabled {
        cursor: not-allowed;
        opacity: .55;
    }

    .product-text-button {
        border: 0;
        background: transparent;
        color: var(--admin-primary);
        font-weight: 800;
        cursor: pointer;
    }

    .product-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 4px;
    }

    .product-form-note {
        margin: -8px 0 0;
        color: var(--admin-muted);
        font-size: 12px;
        text-align: right;
    }

    .product-primary-button,
    .product-secondary-button {
        display: inline-flex;
        height: 42px;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        padding: 0 18px;
        text-decoration: none;
        font-weight: 800;
        cursor: pointer;
    }

    .product-primary-button {
        border: 1px solid var(--admin-primary);
        background: var(--admin-primary);
        color: #fff;
    }

    .product-primary-button:hover {
        background: var(--admin-primary-dark);
    }

    .product-secondary-button {
        border: 1px solid #d8e1e5;
        background: #fff;
        color: #425466;
    }

    @media (max-width: 900px) {

        .product-grid,
        .product-grid-three {
            grid-template-columns: 1fr;
        }

        .product-field-wide {
            grid-column: auto;
        }

        .product-image-row {
            grid-template-columns: 1fr;
        }

        .product-specification-row {
            grid-template-columns: 1fr;
        }

        .product-remove-button {
            width: 100%;
        }
    }
</style>
@endpush

@push('scripts')
<script>{!! file_get_contents(resource_path('views/admin/products/category-brand.js')) !!}</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        function bindRemoveButtons(container) {
            container.querySelectorAll('.product-remove-button').forEach(function (button) {
                button.onclick = function () {
                    if (container.children.length > 1) {
                        button.closest('.product-image-row, .product-specification-row').remove();
                        refreshRows(container);
                    }
                };
                button.disabled = container.children.length <= 1;
            });
        }

        function refreshRows(container) {
            Array.from(container.children).forEach(function (row, index) {
                row.querySelectorAll('input, select').forEach(function (field) {
                    field.name = field.name.replace(/\[\d+\]/, '[' + index + ']');
                });
            });
            bindRemoveButtons(container);
        }

        var imageRows = document.getElementById('image-rows');
        document.getElementById('add-image-row').addEventListener('click', function () {
            var index = imageRows.children.length;
            var row = document.createElement('div');
            row.className = 'product-image-row';
            row.innerHTML =
                '<div class="product-field"><label>Image URL</label><input name="images[' + index + '][image_url]" type="url" placeholder="https://example.com/image.jpg"></div>' +
                '<div class="product-field"><label>Image Type</label><select name="images[' + index + '][image_type]"><option value="main">Main</option><option value="gallery">Gallery</option><option value="thumbnail">Thumbnail</option></select></div>' +
                '<div class="product-field product-field-small"><label>Display Order</label><input name="images[' + index + '][display_order]" type="number" min="0" value="' + index + '"></div>' +
                '<button class="product-remove-button" type="button" aria-label="Remove image">&times;</button>';
            imageRows.appendChild(row);
            bindRemoveButtons(imageRows);
        });

        var specificationRows = document.getElementById('specification-rows');
        document.getElementById('add-specification-row').addEventListener('click', function () {
            var index = specificationRows.children.length;
            var row = document.createElement('div');
            row.className = 'product-specification-row';
            row.innerHTML =
                '<div class="product-field"><label>Specification Name</label><input name="specifications[' + index + '][name]" type="text" placeholder="Example: Screen size"></div>' +
                '<div class="product-field"><label>Specification Value</label><input name="specifications[' + index + '][value]" type="text" placeholder="Example: 6.5 inches"></div>' +
                '<button class="product-remove-button" type="button" aria-label="Remove specification">&times;</button>';
            specificationRows.appendChild(row);
            bindRemoveButtons(specificationRows);
        });

        bindRemoveButtons(imageRows);
        bindRemoveButtons(specificationRows);
    });
</script>
@endpush