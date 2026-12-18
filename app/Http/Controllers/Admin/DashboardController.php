<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $inventory = Inventory::query()
            ->get(['quantity', 'reserved_quantity', 'minimum_quantity']);
        $hasInventory = $inventory->isNotEmpty();

        return response()
            ->view('admin.dashboard.index', [
                'dashboardMetrics' => [
                    'Total Products' => Product::query()->count(),
                    'Available Stock' => $hasInventory ? $inventory->sum(
                        fn (Inventory $item) => $item->quantity - $item->reserved_quantity
                    ) : null,
                    'Low Stock Products' => $hasInventory ? $inventory->filter(
                        fn (Inventory $item) => $item->quantity - $item->reserved_quantity < $item->minimum_quantity
                    )->count() : null,
                ],
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }
}
