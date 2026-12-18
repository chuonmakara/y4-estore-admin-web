<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_and_brands_can_be_added_and_selected_for_products(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('Categories')
            ->assertSee('Brands');

        $this->post(route('catalog.categories.store'), [
            'name' => 'Accessories',
            'description' => 'Store accessories',
        ])->assertRedirect(route('catalog.index').'#categories');

        $this->post(route('catalog.brands.store'), [
            'name' => 'Northwind',
            'category_ids' => [\App\Models\Category::query()->where('name', 'Accessories')->value('id')],
        ])->assertRedirect(route('catalog.index').'#brands');

        $this->get(route('products.create'))
            ->assertOk()
            ->assertSee('Accessories')
            ->assertSee('Northwind')
            ->assertDontSee('Add your first category')
            ->assertDontSee('Add your first brand');
    }

    public function test_duplicate_category_and_brand_names_are_rejected(): void
    {
        Category::create(['name' => 'Accessories']);
        Brand::create(['name' => 'Northwind']);

        $this->actingAs(User::factory()->create())
            ->from(route('catalog.index'))
            ->post(route('catalog.categories.store'), ['name' => 'Accessories'])
            ->assertSessionHasErrors('name');

        $this->from(route('catalog.index'))
            ->post(route('catalog.brands.store'), [
                'name' => 'Northwind',
                'category_ids' => [\App\Models\Category::query()->where('name', 'Accessories')->value('id')],
            ])
            ->assertSessionHasErrors('name');
    }
}
