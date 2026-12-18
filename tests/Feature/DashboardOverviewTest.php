<?php

namespace Tests\Feature;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardOverviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_lists_requested_metrics_without_demo_values(): void
    {
        Product::create([
            'name' => 'Dashboard test product',
            'cost_price' => 10,
            'selling_price' => 20,
            'status' => 'active',
        ]);
        Inventory::create([
            'product_id' => Product::query()->value('id'),
            'quantity' => 12,
            'reserved_quantity' => 2,
            'minimum_quantity' => 15,
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk();

        $metrics = [
            'Total Sales',
            'Total Revenue',
            'Total Orders',
            'Sales Date',
            'Total Customers',
            'Active Customers',
            'New Customers',
            'Total Products',
            'Available Stock',
            'Low Stock Products',
            'Pending Orders',
            'Confirmed Orders',
            'Preparing Orders',
            'Shipped Orders',
            'Completed Orders',
            'Cancelled Orders',
        ];

        foreach ($metrics as $metric) {
            $response->assertSee($metric);
        }

        $this->assertSame(
            count($metrics) - 3,
            substr_count($response->getContent(), '<dd>Unavailable</dd>')
        );
        $response->assertSee('<dd>1</dd>', false)
            ->assertSee('<dd>10</dd>', false)
            ->assertSee('Partial data')
            ->assertSee('Product counts use live records.')
            ->assertSee('Stock metrics appear after opening stock is entered.');
        $response->assertDontSee('Demo data · Not live');
        $response->assertDontSee('$48,294');
        $response->assertDontSee('Olivia Rhye');
    }

    public function test_stock_metrics_remain_unavailable_until_inventory_is_initialized(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertSee('<dt>Available Stock</dt>', false)
            ->assertSee('<dt>Low Stock Products</dt>', false)
            ->assertSee('Stock metrics appear after opening stock is entered.');

        $this->assertSame(15, substr_count($response->getContent(), '<dd>Unavailable</dd>'));
    }
}
