@extends('layouts.admin')

@section('page-title', 'Product Categories & Brands')

@section('content')
    <section class="admin-page-heading catalog-heading" aria-labelledby="catalog-title">
        <div>
            <div class="admin-eyebrow">Product management</div>
            <h1 id="catalog-title">Categories &amp; Brands</h1>
            <p>Add the options that appear in product forms.</p>
        </div>
        <a class="catalog-back-link" href="{{ route('products.index') }}">Back to products</a>
    </section>

    @if (session('success'))
        <p class="catalog-feedback catalog-feedback-success" role="status">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <div class="catalog-feedback catalog-feedback-error" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="catalog-grid">
        <section class="catalog-card" id="categories" aria-labelledby="categories-title">
            <header>
                <div>
                    <h2 id="categories-title">Categories</h2>
                    <p>{{ $categories->count() }} available</p>
                </div>
            </header>
            <form class="catalog-form" method="POST" action="{{ route('catalog.categories.store') }}">
                @csrf
                <label for="category-name">Category name</label>
                <input id="category-name" name="name" type="text" maxlength="255"
                    placeholder="e.g. Accessories" required>
                <label for="category-description">Description <span>(optional)</span></label>
                <textarea id="category-description" name="description" rows="2"></textarea>
                <button class="catalog-submit" type="submit">Add category</button>
            </form>
            <ul class="catalog-list">
                @forelse ($categories as $category)
                    <li>
                        <strong>{{ $category->name }}</strong>
                        @if ($category->description)
                            <span>{{ $category->description }}</span>
                        @endif
                    </li>
                @empty
                    <li class="catalog-empty">No categories yet. Add one above to make it selectable for products.</li>
                @endforelse
            </ul>
        </section>

        <section class="catalog-card" id="brands" aria-labelledby="brands-title">
            <header>
                <div>
                    <h2 id="brands-title">Brands</h2>
                    <p>{{ $brands->count() }} available</p>
                </div>
            </header>
            <form class="catalog-form" method="POST" action="{{ route('catalog.brands.store') }}">
                @csrf
                <label for="brand-name">Brand name</label>
                <input id="brand-name" name="name" type="text" maxlength="255"
                    placeholder="e.g. Example Brand" required>
                <label for="brand-description">Description <span>(optional)</span></label>
                <textarea id="brand-description" name="description" rows="2"></textarea>
                <fieldset class="catalog-category-options">
                    <legend>Categories <span>(select at least one)</span></legend>
                    @foreach ($categories as $category)
                        <label>
                            <input type="checkbox" name="category_ids[]" value="{{ $category->id }}"
                                @checked(in_array($category->id, (array) old('category_ids', [])))>
                            {{ $category->name }}
                        </label>
                    @endforeach
                </fieldset>
                <button class="catalog-submit" type="submit">Add brand</button>
            </form>
            <ul class="catalog-list">
                @forelse ($brands as $brand)
                    <li>
                        <strong>{{ $brand->name }}</strong>
                        @if ($brand->description)
                            <span>{{ $brand->description }}</span>
                        @endif
                        <span>{{ $brand->categories->pluck('name')->join(', ') }}</span>
                    </li>
                @empty
                    <li class="catalog-empty">No brands yet. Add one above to make it selectable for products.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection

@push('styles')
    <style>
        .catalog-heading {
            align-items: center;
        }

        .catalog-back-link {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            border: 1px solid var(--admin-line);
            border-radius: 8px;
            padding: 0 15px;
            background: #fff;
            color: var(--admin-ink);
            font-weight: 700;
            text-decoration: none;
        }

        .catalog-feedback {
            margin: 0 0 16px;
            border: 1px solid;
            border-radius: 9px;
            padding: 12px 15px;
            font-size: 13px;
        }

        .catalog-feedback-success {
            border-color: #bbf7d0;
            background: #f0fdf4;
            color: #166534;
        }

        .catalog-feedback-error {
            border-color: #fecaca;
            background: #fff7f7;
            color: #b42318;
        }

        .catalog-feedback-error p {
            margin: 0;
        }

        .catalog-feedback-error p + p {
            margin-top: 5px;
        }

        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .catalog-card {
            overflow: hidden;
            border: 1px solid var(--admin-line);
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(23, 43, 58, .04);
        }

        .catalog-card > header {
            padding: 18px 20px;
            border-bottom: 1px solid var(--admin-line);
        }

        .catalog-card h2 {
            margin: 0;
            font-size: 16px;
        }

        .catalog-card header p {
            margin: 5px 0 0;
            color: var(--admin-muted);
            font-size: 12px;
        }

        .catalog-form {
            display: grid;
            gap: 8px;
            padding: 18px 20px;
            border-bottom: 1px solid var(--admin-line);
        }

        .catalog-form label {
            color: #425466;
            font-size: 12px;
            font-weight: 700;
        }

        .catalog-form label span {
            color: var(--admin-muted);
            font-weight: 400;
        }

        .catalog-form input,
        .catalog-form textarea {
            width: 100%;
            border: 1px solid #d8e1e5;
            border-radius: 8px;
            padding: 10px 12px;
            background: #fff;
            color: var(--admin-ink);
            font: inherit;
        }

        .catalog-category-options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 14px;
            margin: 4px 0;
            border: 0;
            padding: 0;
        }

        .catalog-category-options legend {
            margin-bottom: 8px;
            color: #425466;
            font-size: 12px;
            font-weight: 700;
        }

        .catalog-category-options legend span {
            color: var(--admin-muted);
            font-weight: 400;
        }

        .catalog-category-options label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }

        .catalog-category-options input {
            width: auto;
            height: auto;
            accent-color: var(--admin-primary);
        }

        .catalog-form input {
            height: 40px;
        }

        .catalog-form textarea {
            resize: vertical;
        }

        .catalog-submit {
            justify-self: start;
            min-height: 40px;
            margin-top: 4px;
            border: 1px solid var(--admin-primary);
            border-radius: 8px;
            padding: 0 15px;
            background: var(--admin-primary);
            color: #fff;
            font: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .catalog-submit:hover {
            background: var(--admin-primary-dark);
        }

        .catalog-list {
            display: grid;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .catalog-list li {
            display: grid;
            gap: 4px;
            padding: 12px 20px;
            border-bottom: 1px solid #edf1f3;
            font-size: 12px;
        }

        .catalog-list li:last-child {
            border-bottom: 0;
        }

        .catalog-list li span,
        .catalog-empty {
            color: var(--admin-muted);
        }

        @media (max-width: 760px) {
            .catalog-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>
@endpush
