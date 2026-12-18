<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Http\Controllers\Controller;
use Illuminate\Support\Arr;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        return view('admin.products.index', [
            'products' => Product::with(['category', 'brand', 'skuRecord', 'images'])
                ->orderByDesc('id')
                ->paginate(15),
        ]);
    }

    public function create()
    {
        $categories = Category::query()
            ->where('status', 'active')
            ->with(['brands' => fn (BelongsToMany $query) => $query->where('status', 'active')->orderBy('name')])
            ->orderBy('name')
            ->get();

        return view('admin.products.create', [
            'categories' => $categories,
            'brandOptionsByCategory' => $this->brandOptionsByCategory($categories),
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();

        $product = DB::transaction(function () use ($validated) {
            $product = Product::create(Arr::only($validated, [
                'name',
                'description',
                'category_id',
                'brand_id',
                'model',
                'cost_price',
                'selling_price',
                'warranty_period',
                'status',
            ]));

            $this->replaceImages($product, $validated['images'] ?? []);
            $this->replaceSpecifications($product, $validated['specifications'] ?? []);
            $product->skuRecord()->create([
                'sku' => $validated['sku'],
                'barcode' => $validated['barcode'] ?? null,
                'status' => $validated['sku_status'],
            ]);

            return $product;
        });

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'brand', 'images', 'specifications', 'skuRecord']);

        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $product->load(['images', 'specifications', 'skuRecord']);
        $categories = Category::query()
            ->with(['brands' => fn (BelongsToMany $query) => $query->orderBy('name')])
            ->orderBy('name')
            ->get();

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => $categories,
            'brandOptionsByCategory' => $this->brandOptionsByCategory($categories),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $product) {
            $product->update(Arr::only($validated, [
                'name',
                'description',
                'category_id',
                'brand_id',
                'model',
                'cost_price',
                'selling_price',
                'warranty_period',
                'status',
            ]));

            $this->replaceImages($product, $validated['images'] ?? []);
            $this->replaceSpecifications($product, $validated['specifications'] ?? []);
            $product->skuRecord()->updateOrCreate([], [
                'sku' => $validated['sku'],
                'barcode' => $validated['barcode'] ?? null,
                'status' => $validated['sku_status'],
            ]);
        });

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Product updated successfully.');
    }

    private function replaceImages(Product $product, array $images): void
    {
        $product->images()->delete();

        foreach ($images as $index => $image) {
            if (! filled($image['image_url'] ?? null)) {
                continue;
            }

            $product->images()->create([
                'image_url' => $image['image_url'],
                'image_type' => $image['image_type'] ?? 'gallery',
                'display_order' => $image['display_order'] ?? $index,
            ]);
        }
    }

    private function replaceSpecifications(Product $product, array $specifications): void
    {
        $product->specifications()->delete();

        foreach ($specifications as $specification) {
            if (! filled($specification['name'] ?? null) || ! filled($specification['value'] ?? null)) {
                continue;
            }

            $product->specifications()->create([
                'specification_name' => $specification['name'],
                'specification_value' => $specification['value'],
            ]);
        }
    }

    /**
     * @return array<int, array<int, array{id: int, name: string}>>
     */
    private function brandOptionsByCategory(Collection $categories): array
    {
        return $categories->mapWithKeys(fn (Category $category) => [
            $category->id => $category->brands
                ->map(fn (Brand $brand) => ['id' => $brand->id, 'name' => $brand->name])
                ->values()
                ->all(),
        ])->all();
    }
}
