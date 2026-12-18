<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        return view('admin.catalog.index', [
            'categories' => Category::query()->orderBy('name')->get(),
            'brands' => Brand::query()->with('categories')->orderBy('name')->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
        ]);

        Category::query()->create($validated);

        return redirect()
            ->route('catalog.index')
            ->withFragment('categories')
            ->with('success', 'Category added successfully.');
    }

    public function storeBrand(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:brands,name'],
            'description' => ['nullable', 'string'],
            'category_ids' => ['required', 'array', 'min:1'],
            'category_ids.*' => ['required', 'integer', 'exists:categories,id'],
        ]);

        DB::transaction(function () use ($validated) {
            $brand = Brand::query()->create(Arr::only($validated, ['name', 'description']));

            $brand->categories()->sync($validated['category_ids']);
        });

        return redirect()
            ->route('catalog.index')
            ->withFragment('brands')
            ->with('success', 'Brand added successfully.');
    }
}
