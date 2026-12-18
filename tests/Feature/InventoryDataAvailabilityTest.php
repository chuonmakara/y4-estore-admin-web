<?php

namespace Tests\Feature;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryDataAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_inventory_pages_start_empty_without_fabricated_records(): void
    {
        $this->actingAs(User::factory()->create());

        $pages = [
            'inventory.index' => 'No stock records yet.',
            'inventory.stock-in' => 'No stock-in movements have been recorded.',
            'inventory.stock-out' => 'No stock-out movements have been recorded.',
            'inventory.low-stock' => 'No low-stock products.',
        ];

        foreach ($pages as $route => $source) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee($source)
                ->assertDontSee('PRD-1001')
                ->assertDontSee('MOV-8041');
        }
    }

    public function test_opening_stock_and_movements_update_inventory_records(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Inventory test product',
            'cost_price' => 10,
            'selling_price' => 20,
            'status' => 'active',
        ]);

        $this->actingAs($user)
            ->post(route('inventory.store'), [
                'product_id' => $product->id,
                'quantity' => 10,
                'reserved_quantity' => 2,
                'minimum_quantity' => 10,
            ])
            ->assertRedirect(route('inventory.index'));

        $this->post(route('inventory.stock-in.store'), [
            'product_id' => $product->id,
            'quantity' => 5,
            'reason' => 'Supplier delivery',
        ])->assertRedirect(route('inventory.stock-in'));

        $this->post(route('inventory.stock-out.store'), [
            'product_id' => $product->id,
            'quantity' => 4,
            'reason' => 'Customer order',
        ])->assertRedirect(route('inventory.stock-out'));

        $this->assertDatabaseHas('inventories', [
            'product_id' => $product->id,
            'quantity' => 11,
            'reserved_quantity' => 2,
        ]);
        $this->assertDatabaseCount('inventory_movements', 3);

        $this->get(route('inventory.index'))
            ->assertOk()
            ->assertSee('Inventory test product')
            ->assertSee('>11</td>', false)
            ->assertSee('>9</span>', false);

        $this->get(route('inventory.stock-in'))
            ->assertOk()
            ->assertSee('Supplier delivery')
            ->assertSee('+5');

        $this->get(route('inventory.stock-out'))
            ->assertOk()
            ->assertSee('Customer order')
            ->assertSee('-4');

        $this->get(route('inventory.low-stock'))
            ->assertOk()
            ->assertSee('Inventory test product')
            ->assertSee('>9</span>', false)
            ->assertSee('Low');
    }

    public function test_stock_out_cannot_reduce_stock_below_reserved_quantity(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Reserved stock product',
            'cost_price' => 10,
            'selling_price' => 20,
            'status' => 'active',
        ]);
        Inventory::create([
            'product_id' => $product->id,
            'quantity' => 5,
            'reserved_quantity' => 2,
            'minimum_quantity' => 1,
        ]);

        $this->actingAs($user)
            ->post(route('inventory.stock-out.store'), [
                'product_id' => $product->id,
                'quantity' => 4,
                'reason' => 'Customer order',
            ])
            ->assertSessionHasErrors('quantity');

        $this->assertDatabaseHas('inventories', [
            'product_id' => $product->id,
            'quantity' => 5,
        ]);
        $this->assertDatabaseCount('inventory_movements', 0);
    }
}
