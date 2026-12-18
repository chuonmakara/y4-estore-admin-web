<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CategoryBrandSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCategoryBrandTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_brand_seed_is_idempotent_and_creates_expected_relationships(): void
    {
        $this->seed(CategoryBrandSeeder::class);
        $counts = [
            'categories' => Category::query()->count(),
            'brands' => Brand::query()->count(),
            'relationships' => \Illuminate\Support\Facades\DB::table('brand_category')->count(),
        ];

        $this->seed(CategoryBrandSeeder::class);

        $this->assertSame(10, $counts['categories']);
        $this->assertSame(90, $counts['relationships']);
        $this->assertSame($counts['categories'], Category::query()->count());
        $this->assertSame($counts['brands'], Brand::query()->count());
        $this->assertSame($counts['relationships'], \Illuminate\Support\Facades\DB::table('brand_category')->count());
        $this->assertTrue(
            Category::query()->where('name', 'Smartphones')->firstOrFail()
                ->brands()->where('name', 'Apple')->exists()
        );
        $this->assertFalse(
            Category::query()->where('name', 'Smartphones')->firstOrFail()
                ->brands()->where('name', 'Lenovo')->exists()
        );
    }

    public function test_product_store_and_update_reject_brands_outside_the_selected_category(): void
    {
        $this->seed(CategoryBrandSeeder::class);
        $smartphones = Category::query()->where('name', 'Smartphones')->firstOrFail();
        $apple = Brand::query()->where('name', 'Apple')->firstOrFail();
        $lenovo = Brand::query()->where('name', 'Lenovo')->firstOrFail();

        $this->actingAs(User::factory()->create())
            ->post(route('products.store'), $this->productData($smartphones, $lenovo, 'INVALID-STORE'))
            ->assertSessionHasErrors('brand_id');

        $product = Product::query()->create([
            'name' => 'Existing phone',
            'category_id' => $smartphones->id,
            'brand_id' => $apple->id,
            'cost_price' => 100,
            'selling_price' => 150,
            'status' => 'active',
        ]);
        $product->skuRecord()->create(['sku' => 'EXISTING-PHONE', 'status' => 'active']);

        $this->put(route('products.update', $product), $this->productData($smartphones, $lenovo, 'EXISTING-PHONE'))
            ->assertSessionHasErrors('brand_id');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'category_id' => $smartphones->id,
            'brand_id' => $apple->id,
        ]);
    }

    public function test_product_forms_filter_brands_and_edit_preselects_saved_values(): void
    {
        $this->seed(CategoryBrandSeeder::class);
        $category = Category::query()->where('name', 'Smartphones')->firstOrFail();
        $brand = Brand::query()->where('name', 'Apple')->firstOrFail();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('products.create'))
            ->assertOk()
            ->assertSee('data-category-select', false)
            ->assertSee('data-brand-options=', false)
            ->assertSee('data-brand-select', false)
            ->assertSee('disabled', false);

        $product = Product::query()->create([
            'name' => 'Apple phone',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'cost_price' => 100,
            'selling_price' => 150,
            'status' => 'active',
        ]);

        $this->get(route('products.edit', $product))
            ->assertOk()
            ->assertSee('data-selected-brand="'.$brand->id.'"', false)
            ->assertSee('<option value="'.$category->id.'" selected>', false)
            ->assertSee('<option value="'.$brand->id.'" selected>', false);

        $emptyCategory = Category::query()->create(['name' => 'Unbranded category']);
        $product->update(['category_id' => $emptyCategory->id, 'brand_id' => null]);

        $this->get(route('products.edit', $product))
            ->assertOk()
            ->assertSee('No brands available for this category.');
    }

    private function productData(Category $category, Brand $brand, string $sku): array
    {
        return [
            'name' => 'Test product',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'cost_price' => 10,
            'selling_price' => 20,
            'status' => 'active',
            'sku' => $sku,
            'sku_status' => 'active',
        ];
    }
}
