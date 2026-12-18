<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_creation_persists_product_images_specifications_and_sku(): void
    {
        $category = Category::create(['name' => 'Electronics']);
        $brand = Brand::create(['name' => 'Example Brand']);
        $category->brands()->attach($brand);

        $response = $this->actingAs(User::factory()->create())
            ->post(route('products.store'), [
                'name' => 'Wireless Headphones',
                'description' => 'Over-ear headphones',
                'category_id' => $category->id,
                'brand_id' => $brand->id,
                'model' => 'WH-100',
                'cost_price' => '25.50',
                'selling_price' => '49.99',
                'warranty_period' => '12 months',
                'status' => 'active',
                'images' => [
                    ['image_url' => 'https://example.test/headphones.jpg', 'image_type' => 'main', 'display_order' => 0],
                ],
                'specifications' => [
                    ['name' => 'Connectivity', 'value' => 'Bluetooth'],
                ],
                'sku' => 'WH-100-BLK',
                'barcode' => '1234567890123',
                'sku_status' => 'active',
            ]);

        $product = Product::query()->firstOrFail();

        $response->assertRedirect(route('products.show', $product));
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Wireless Headphones',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'selling_price' => '49.99',
        ]);
        $this->assertDatabaseHas('product_images', [
            'product_id' => $product->id,
            'image_url' => 'https://example.test/headphones.jpg',
            'image_type' => 'main',
        ]);
        $this->assertDatabaseHas('product_specifications', [
            'product_id' => $product->id,
            'specification_name' => 'Connectivity',
            'specification_value' => 'Bluetooth',
        ]);
        $this->assertDatabaseHas('product_skus', [
            'product_id' => $product->id,
            'sku' => 'WH-100-BLK',
            'barcode' => '1234567890123',
        ]);
    }

    public function test_product_update_allows_its_existing_sku_and_updates_related_rows(): void
    {
        $category = Category::create(['name' => 'Product category']);
        $product = Product::create([
            'name' => 'Old product',
            'category_id' => $category->id,
            'cost_price' => 10,
            'selling_price' => 20,
            'status' => 'active',
        ]);
        $product->skuRecord()->create([
            'sku' => 'UNCHANGED-SKU',
            'status' => 'active',
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->put(route('products.update', $product), [
                'name' => 'Updated product',
                'category_id' => $category->id,
                'cost_price' => '12.00',
                'selling_price' => '24.00',
                'status' => 'active',
                'sku' => 'UNCHANGED-SKU',
                'sku_status' => 'inactive',
                'images' => [['image_url' => '', 'image_type' => 'main', 'display_order' => 0]],
                'specifications' => [['name' => '', 'value' => '']],
            ]);

        $response->assertRedirect(route('products.show', $product));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Updated product']);
        $this->assertDatabaseHas('product_skus', [
            'product_id' => $product->id,
            'sku' => 'UNCHANGED-SKU',
            'status' => 'inactive',
        ]);
    }

    public function test_product_pages_render_from_persisted_records(): void
    {
        $product = Product::create([
            'name' => 'Catalog item',
            'cost_price' => 8,
            'selling_price' => 12,
            'status' => 'active',
        ]);
        $product->skuRecord()->create([
            'sku' => 'CATALOG-ITEM',
            'status' => 'active',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Catalog item')
            ->assertSee('CATALOG-ITEM');

        $this->get(route('products.create'))->assertOk()->assertSee('Create Product');
        $this->get(route('products.show', $product))->assertOk()->assertSee('Catalog item');
        $this->get(route('products.edit', $product))->assertOk()->assertSee('Save Changes');
    }

    public function test_dashboard_product_and_inventory_sidebar_links_are_navigable(): void
    {
        $user = User::factory()->create();

        $dashboard = $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk();

        $dashboard->assertSee(route('products.index'), false);
        $dashboard->assertSee(route('inventory.index'), false);
        $dashboard->assertDontSee('data-demo="Products"', false);
        $dashboard->assertDontSee('data-demo="Inventory"', false);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Products')
            ->assertSee('class="sidebar admin-sidebar"', false)
            ->assertSee('nav-link admin-nav-link active', false);
        $this->get(route('inventory.index'))
            ->assertOk()
            ->assertSee('Inventory')
            ->assertSee('class="sidebar admin-sidebar"', false)
            ->assertSee('nav-link admin-nav-link active', false);
    }
}
