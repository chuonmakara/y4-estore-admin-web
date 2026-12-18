<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_finds_products_by_related_catalog_data_and_team_members(): void
    {
        $category = Category::create(['name' => 'Audio equipment']);
        $brand = Brand::create(['name' => 'Northwind Audio']);
        $product = Product::create([
            'name' => 'Wireless Headphones',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'model' => 'WH-100',
            'cost_price' => 25.50,
            'selling_price' => 49.99,
            'status' => 'active',
        ]);
        $product->skuRecord()->create(['sku' => 'WH-100-BLK', 'status' => 'active']);
        $member = User::factory()->create([
            'name' => 'Jordan Rivera',
            'email' => 'jordan@example.test',
            'role' => 'Manager',
        ]);

        $this->actingAs(User::factory()->create())
            ->getJson(route('admin.search', ['q' => 'northwind']))
            ->assertOk()
            ->assertJsonFragment([
                'type' => 'Product',
                'title' => 'Wireless Headphones',
                'url' => route('products.show', $product),
            ]);

        $this->getJson(route('admin.search', ['q' => 'jordan@example.test']))
            ->assertOk()
            ->assertJsonFragment([
                'type' => 'Team member',
                'title' => 'Jordan Rivera',
                'description' => 'Manager · jordan@example.test',
                'url' => route('staff.index'),
            ]);
    }

    public function test_search_returns_an_empty_result_for_blank_terms_and_rejects_long_terms(): void
    {
        $this->actingAs(User::factory()->create())
            ->getJson(route('admin.search', ['q' => '   ']))
            ->assertOk()
            ->assertExactJson(['results' => []]);

        $this->getJson(route('admin.search', ['q' => str_repeat('a', 101)]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('q');
    }

    public function test_search_requires_authentication(): void
    {
        $this->get(route('admin.search', ['q' => 'products']))
            ->assertRedirect(route('login'));
    }

    public function test_dashboard_and_products_share_the_searchable_admin_header(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('class="admin-header"', false)
            ->assertSee('data-open-search', false)
            ->assertSee('id="adminSearchDialog"', false);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('class="admin-header"', false)
            ->assertSee('data-open-search', false)
            ->assertSee('id="adminSearchDialog"', false);
    }
}
