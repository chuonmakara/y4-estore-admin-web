<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardOverviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_lists_requested_metrics_without_demo_values(): void
    {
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
            count($metrics),
            substr_count($response->getContent(), '<dd>Unavailable</dd>')
        );
        $response->assertSee('Values are unavailable, not zero.');
        $response->assertDontSee('Demo data · Not live');
        $response->assertDontSee('$48,294');
        $response->assertDontSee('Olivia Rhye');
    }
}
