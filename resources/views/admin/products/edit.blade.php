@extends('layouts.admin')

@section('page-title', 'Edit Product')

@section('content')
    @php
        $productImages = old('images', $product->images ?? []);
        $productSpecifications = old('specifications', $product->specifications ?? []);
        $skuRecord = $product->skuRecord;
        $selectedCategoryId = old('category_id', $product->category_id);
        $selectedBrandId = old('brand_id', $product->brand_id);
        $selectedCategory = $categories->firstWhere('id', (int) $selectedCategoryId);
    @endphp

    <section class="admin-page-heading product-edit-heading" aria-labelledby="product-edit-title">
        <div>
            <div class="admin-eyebrow">Product management</div>
            <h1 id="product-edit-title">Edit Product</h1>
            <p>Update product information, images, specifications, and SKU details.</p>
        </div>
        <a class="product-edit-secondary" href="{{ route('products.index') }}">Back to products</a>
    </section>

    <form class="product-edit-form" action="{{ route('products.update', $product) }}" method="post">
        @csrf
        @method('put')
        @if ($errors->any())
            <div class="product-edit-errors" role="alert">
                <strong>Please correct the following:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="product-edit-card" aria-labelledby="edit-information-title">
            <header><span>01</span><h2 id="edit-information-title">Product Information</h2></header>
            <div class="product-edit-grid">
                <div class="product-edit-field product-edit-wide">
                    <label for="edit-name">Product Name <span>*</span></label>
                    <input id="edit-name" name="name" type="text" value="{{ old('name', $product->name ?? '') }}" required>
                </div>
                <div class="product-edit-field" data-category-brand-picker>
                    <label for="edit-category">Category <span>*</span></label>
                    <select id="edit-category" name="category_id" data-category-select required>
                        <option value="">Select a category</option>
                        @foreach ($categories ?? [] as $category)
                            <option value="{{ $category->id }}" @selected((string) $selectedCategoryId === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @if ($categories->isEmpty())
                        <a class="product-edit-field-hint" href="{{ route('catalog.index') }}">Add your first category</a>
                    @endif
                    <label for="edit-brand">Brand</label>
                    <select id="edit-brand" name="brand_id" data-brand-select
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
                    <span class="product-edit-field-hint" data-brand-message role="status" aria-live="polite">
                        {{ $selectedCategory && $selectedCategory->brands->isEmpty() ? 'No brands available for this category.' : '' }}
                    </span>
                </div>
                <div class="product-edit-field">
                    <label for="edit-model">Model</label>
                    <input id="edit-model" name="model" type="text" value="{{ old('model', $product->model ?? '') }}">
                </div>
                <div class="product-edit-field">
                    <label for="edit-warranty">Warranty Period</label>
                    <input id="edit-warranty" name="warranty_period" type="text" value="{{ old('warranty_period', $product->warranty_period ?? '') }}" placeholder="Example: 12 months">
                </div>
                <div class="product-edit-field">
                    <label for="edit-cost">Cost Price <span>*</span></label>
                    <input id="edit-cost" name="cost_price" type="number" min="0" step="0.01" value="{{ old('cost_price', $product->cost_price ?? '') }}" required>
                </div>
                <div class="product-edit-field">
                    <label for="edit-selling">Selling Price <span>*</span></label>
                    <input id="edit-selling" name="selling_price" type="number" min="0" step="0.01" value="{{ old('selling_price', $product->selling_price ?? '') }}" required>
                </div>
                <div class="product-edit-field">
                    <label for="edit-status">Status <span>*</span></label>
                    <select id="edit-status" name="status" required>
                        <option value="active" @selected(old('status', $product->status ?? '') === 'active')>Active</option>
                        <option value="inactive" @selected(old('status', $product->status ?? '') === 'inactive')>Inactive</option>
                    </select>
                </div>
                <div class="product-edit-field product-edit-wide">
                    <label for="edit-description">Description</label>
                    <textarea id="edit-description" name="description" rows="5">{{ old('description', $product->description ?? '') }}</textarea>
                </div>
            </div>
        </section>

        <section class="product-edit-card" aria-labelledby="edit-images-title">
            <header>
                <span>02</span><h2 id="edit-images-title">Product Images</h2>
                <button class="product-edit-add" type="button" id="add-edit-image">+ Add image</button>
            </header>
            <div class="product-edit-rows" id="edit-image-rows">
                @forelse ($productImages as $index => $image)
                    <div class="product-edit-row product-edit-image-row">
                        <div class="product-edit-field">
                            <label>Image URL</label>
                            <input name="images[{{ $index }}][image_url]" type="url" value="{{ data_get($image, 'image_url', '') }}" placeholder="https://example.com/image.jpg">
                        </div>
                        <div class="product-edit-field">
                            <label>Image Type</label>
                            <select name="images[{{ $index }}][image_type]">
                                @foreach (['main' => 'Main', 'gallery' => 'Gallery', 'thumbnail' => 'Thumbnail'] as $type => $label)
                                    <option value="{{ $type }}" @selected(data_get($image, 'image_type', 'gallery') === $type)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="product-edit-field">
                            <label>Display Order</label>
                            <input name="images[{{ $index }}][display_order]" type="number" min="0" value="{{ data_get($image, 'display_order', $index) }}">
                        </div>
                        <button class="product-edit-remove" type="button" aria-label="Remove image">&times;</button>
                    </div>
                @empty
                    <div class="product-edit-row product-edit-image-row">
                        <div class="product-edit-field">
                            <label>Image URL</label>
                            <input name="images[0][image_url]" type="url" placeholder="https://example.com/image.jpg">
                        </div>
                        <div class="product-edit-field">
                            <label>Image Type</label>
                            <select name="images[0][image_type]">
                                <option value="main">Main</option>
                                <option value="gallery">Gallery</option>
                                <option value="thumbnail">Thumbnail</option>
                            </select>
                        </div>
                        <div class="product-edit-field">
                            <label>Display Order</label>
                            <input name="images[0][display_order]" type="number" min="0" value="0">
                        </div>
                        <button class="product-edit-remove" type="button" aria-label="Remove image" disabled>&times;</button>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="product-edit-card" aria-labelledby="edit-specifications-title">
            <header>
                <span>03</span><h2 id="edit-specifications-title">Product Specifications</h2>
                <button class="product-edit-add" type="button" id="add-edit-specification">+ Add specification</button>
            </header>
            <div class="product-edit-rows" id="edit-specification-rows">
                @forelse ($productSpecifications as $index => $specification)
                    <div class="product-edit-row product-edit-spec-row">
                        <div class="product-edit-field">
                            <label>Specification Name</label>
                            <input name="specifications[{{ $index }}][name]" type="text" value="{{ data_get($specification, 'name', data_get($specification, 'specification_name', '')) }}">
                        </div>
                        <div class="product-edit-field">
                            <label>Specification Value</label>
                            <input name="specifications[{{ $index }}][value]" type="text" value="{{ data_get($specification, 'value', data_get($specification, 'specification_value', '')) }}">
                        </div>
                        <button class="product-edit-remove" type="button" aria-label="Remove specification">&times;</button>
                    </div>
                @empty
                    <div class="product-edit-row product-edit-spec-row">
                        <div class="product-edit-field">
                            <label>Specification Name</label>
                            <input name="specifications[0][name]" type="text" placeholder="Example: Screen size">
                        </div>
                        <div class="product-edit-field">
                            <label>Specification Value</label>
                            <input name="specifications[0][value]" type="text" placeholder="Example: 6.5 inches">
                        </div>
                        <button class="product-edit-remove" type="button" aria-label="Remove specification" disabled>&times;</button>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="product-edit-card" aria-labelledby="edit-sku-title">
            <header><span>04</span><h2 id="edit-sku-title">SKU Management</h2></header>
            <div class="product-edit-grid product-edit-grid-three">
                <div class="product-edit-field">
                    <label for="edit-sku">SKU <span>*</span></label>
                    <input id="edit-sku" name="sku" type="text" value="{{ old('sku', $skuRecord->sku ?? '') }}" required>
                </div>
                <div class="product-edit-field">
                    <label for="edit-barcode">Barcode</label>
                    <input id="edit-barcode" name="barcode" type="text" value="{{ old('barcode', $skuRecord->barcode ?? '') }}">
                </div>
                <div class="product-edit-field">
                    <label for="edit-sku-status">SKU Status <span>*</span></label>
                    <select id="edit-sku-status" name="sku_status" required>
                        <option value="active" @selected(old('sku_status', $skuRecord->status ?? 'active') === 'active')>Active</option>
                        <option value="inactive" @selected(old('sku_status', $skuRecord->status ?? '') === 'inactive')>Inactive</option>
                    </select>
                </div>
            </div>
        </section>

        <div class="product-edit-actions">
            <a class="product-edit-secondary" href="{{ route('products.index') }}">Cancel</a>
            <button type="submit" class="product-edit-submit">Save Changes</button>
        </div>
    </form>
@endsection

@push('styles')
    <style>
        .product-edit-heading { align-items: center; }
        .product-edit-form { display: grid; gap: 18px; }
        .product-edit-card {
            overflow: hidden;
            border: 1px solid var(--admin-line);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(23, 43, 58, .04);
        }
        .product-edit-card > header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 18px 22px;
            border-bottom: 1px solid var(--admin-line);
        }
        .product-edit-card > header h2 { margin-right: auto; }
        .product-edit-add {
            border: 0;
            background: transparent;
            color: var(--admin-primary);
            font: inherit;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
        }
        .product-edit-card > header span {
            display: grid;
            width: 31px;
            height: 31px;
            place-items: center;
            border-radius: 9px;
            background: #eaf5f6;
            color: var(--admin-primary);
            font-size: 11px;
            font-weight: 800;
        }
        .product-edit-card h2 { margin: 0; font-size: 16px; }
        .product-edit-grid, .product-edit-rows { display: grid; gap: 16px; padding: 22px; }
        .product-edit-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .product-edit-grid-three { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .product-edit-wide { grid-column: 1 / -1; }
        .product-edit-field { display: grid; align-content: start; gap: 7px; }
        .product-edit-field label { color: #425466; font-size: 13px; font-weight: 700; }
        .product-edit-field label span { color: #dc3545; }
    }

    .product-edit-field-hint {
        color: var(--admin-primary);
        font-size: 11px;
        text-decoration: none;
    }

    .product-edit-field-hint:hover {
        text-decoration: underline; }
        .product-edit-field input, .product-edit-field select, .product-edit-field textarea {
            width: 100%;
            min-width: 0;
            border: 1px solid #d8e1e5;
            border-radius: 8px;
            background: #fff;
            color: var(--admin-ink);
            font: inherit;
        }
        .product-edit-field input, .product-edit-field select { height: 42px; padding: 0 11px; }
        .product-edit-field textarea { min-height: 110px; padding: 11px; resize: vertical; }
        .product-edit-row { display: grid; align-items: end; gap: 12px; }
        .product-edit-image-row { grid-template-columns: minmax(0, 1.6fr) minmax(130px, .8fr) 120px 36px; }
        .product-edit-spec-row { grid-template-columns: repeat(2, minmax(0, 1fr)) 36px; }
        .product-edit-remove {
            width: 36px;
            height: 42px;
            border: 1px solid #e3eaed;
            border-radius: 8px;
            background: #fff;
            color: #a3adb4;
            font: inherit;
            cursor: pointer;
        }
        .product-edit-remove:not(:disabled):hover { border-color: #fecaca; background: #fff1f2; color: #dc3545; }
        .product-edit-remove:disabled { cursor: not-allowed; opacity: .55; }
        .product-edit-actions { display: flex; justify-content: flex-end; gap: 10px; }
        .product-edit-secondary, .product-edit-submit {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            border: 1px solid #d8e1e5;
            border-radius: 8px;
            padding: 0 16px;
            background: #fff;
            color: #425466;
            font: inherit;
            font-weight: 800;
            text-decoration: none;
        }
        .product-edit-submit { border-color: var(--admin-primary); background: var(--admin-primary); color: #fff; }
        .product-edit-errors {
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 14px 18px;
            background: #fff1f2;
            color: #9f1239;
        }
        .product-edit-errors ul { margin: 8px 0 0; padding-left: 20px; }
        @media (max-width: 800px) {
            .product-edit-grid, .product-edit-grid-three, .product-edit-image-row, .product-edit-spec-row { grid-template-columns: 1fr; }
            .product-edit-remove { width: 100%; }
            .product-edit-wide { grid-column: auto; }
        }
    </style>
@endpush

@push('scripts')
    <script>{!! file_get_contents(resource_path('views/admin/products/category-brand.js')) !!}</script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function bindRows(container, selector, prefix) {
                container.querySelectorAll('.product-edit-remove').forEach(function (button) {
                    button.onclick = function () {
                        if (container.children.length > 1) {
                            button.closest(selector).remove();
                            refreshRows(container, selector, prefix);
                        }
                    };
                    button.disabled = container.children.length <= 1;
                });
            }

            function refreshRows(container, selector, prefix) {
                Array.from(container.children).forEach(function (row, index) {
                    row.querySelectorAll('input, select').forEach(function (field) {
                        field.name = field.name.replace(/\[\d+\]/, '[' + index + ']');
                    });
                });
                bindRows(container, selector, prefix);
            }

            var imageRows = document.getElementById('edit-image-rows');
            var specificationRows = document.getElementById('edit-specification-rows');

            document.getElementById('add-edit-image').addEventListener('click', function () {
                var index = imageRows.children.length;
                var row = document.createElement('div');
                row.className = 'product-edit-row product-edit-image-row';
                row.innerHTML =
                    '<div class="product-edit-field"><label>Image URL</label><input name="images[' + index + '][image_url]" type="url" placeholder="https://example.com/image.jpg"></div>' +
                    '<div class="product-edit-field"><label>Image Type</label><select name="images[' + index + '][image_type]"><option value="main">Main</option><option value="gallery">Gallery</option><option value="thumbnail">Thumbnail</option></select></div>' +
                    '<div class="product-edit-field"><label>Display Order</label><input name="images[' + index + '][display_order]" type="number" min="0" value="' + index + '"></div>' +
                    '<button class="product-edit-remove" type="button" aria-label="Remove image">&times;</button>';
                imageRows.appendChild(row);
                bindRows(imageRows, '.product-edit-image-row', 'images');
            });

            document.getElementById('add-edit-specification').addEventListener('click', function () {
                var index = specificationRows.children.length;
                var row = document.createElement('div');
                row.className = 'product-edit-row product-edit-spec-row';
                row.innerHTML =
                    '<div class="product-edit-field"><label>Specification Name</label><input name="specifications[' + index + '][name]" type="text"></div>' +
                    '<div class="product-edit-field"><label>Specification Value</label><input name="specifications[' + index + '][value]" type="text"></div>' +
                    '<button class="product-edit-remove" type="button" aria-label="Remove specification">&times;</button>';
                specificationRows.appendChild(row);
                bindRows(specificationRows, '.product-edit-spec-row', 'specifications');
            });

            bindRows(imageRows, '.product-edit-image-row', 'images');
            bindRows(specificationRows, '.product-edit-spec-row', 'specifications');
        });
    </script>
@endpush