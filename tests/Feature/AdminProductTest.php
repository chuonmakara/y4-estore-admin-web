<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_index_renders_for_authenticated_users(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get(route('products.index'));

        $response->assertOk()
            ->assertSee('Products')
            ->assertSee('Manage product details, pricing, categories, brands, and SKUs.');
    }

    public function test_products_index_redirects_guests_to_login(): void
    {
        $this->get(route('products.index'))
            ->assertRedirect(route('login'));
    }

    public function test_products_index_shows_the_product_thumbnail_when_available(): void
    {
        $product = Product::create([
            'name' => 'Thumbnail product',
            'cost_price' => 10,
            'selling_price' => 20,
            'status' => 'active',
        ]);
        $product->images()->createMany([
            [
                'image_url' => 'https://example.test/main.jpg',
                'image_type' => 'main',
                'display_order' => 0,
            ],
            [
                'image_url' => 'https://example.test/thumbnail.jpg',
                'image_type' => 'thumbnail',
                'display_order' => 1,
            ],
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('src="https://example.test/thumbnail.jpg"', false)
            ->assertSee('alt="Thumbnail product thumbnail"', false)
            ->assertDontSee('src="https://example.test/main.jpg"', false);
    }
}
