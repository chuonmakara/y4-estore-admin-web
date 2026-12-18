<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $term = trim($validated['q'] ?? '');

        if ($term === '') {
            return response()->json(['results' => []]);
        }

        $pattern = '%'.$term.'%';

        $products = Product::query()
            ->with(['category:id,name', 'brand:id,name', 'skuRecord:id,product_id,sku'])
            ->where(function (Builder $query) use ($pattern, $term) {
                $query->where('name', 'like', $pattern)
                    ->orWhere('model', 'like', $pattern)
                    ->orWhere('description', 'like', $pattern)
                    ->orWhere('status', 'like', $pattern)
                    ->orWhere('warranty_period', 'like', $pattern)
                    ->orWhereHas('category', function (Builder $category) use ($pattern) {
                        $category->where('name', 'like', $pattern)
                            ->orWhere('description', 'like', $pattern);
                    })
                    ->orWhereHas('brand', function (Builder $brand) use ($pattern) {
                        $brand->where('name', 'like', $pattern)
                            ->orWhere('description', 'like', $pattern);
                    })
                    ->orWhereHas('skuRecord', function (Builder $sku) use ($pattern) {
                        $sku->where('sku', 'like', $pattern)
                            ->orWhere('barcode', 'like', $pattern)
                            ->orWhere('status', 'like', $pattern);
                    })
                    ->orWhereHas('specifications', function (Builder $specification) use ($pattern) {
                        $specification->where('specification_name', 'like', $pattern)
                            ->orWhere('specification_value', 'like', $pattern);
                    });

                if (ctype_digit($term)) {
                    $query->orWhere('id', (int) $term)
                        ->orWhere('selling_price', 'like', $pattern)
                        ->orWhere('cost_price', 'like', $pattern);
                }
            })
            ->orderBy('name')
            ->limit(8)
            ->get()
            ->map(function (Product $product) {
                $details = array_filter([
                    $product->category?->name,
                    $product->brand?->name,
                    $product->skuRecord?->sku,
                ]);

                return [
                    'type' => 'Product',
                    'title' => $product->name,
                    'description' => implode(' · ', $details),
                    'url' => route('products.show', $product),
                ];
            });

        $users = User::query()
            ->where(function (Builder $query) use ($pattern) {
                $query->where('name', 'like', $pattern)
                    ->orWhere('email', 'like', $pattern)
                    ->orWhere('role', 'like', $pattern);
            })
            ->orderBy('name')
            ->limit(8)
            ->get(['name', 'email', 'role'])
            ->map(function (User $user) {
                return [
                    'type' => 'Team member',
                    'title' => $user->name,
                    'description' => implode(' · ', array_filter([$user->role, $user->email])),
                    'url' => route('staff.index'),
                ];
            });

        return response()->json([
            'results' => $products->concat($users)->values(),
        ]);
    }
}
