<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class InventoryController extends Controller
{
    public function index()
    {
        return response()->view('admin.inventory.index', [
            'stocks' => [
                ['product_id' => 'PRD-1001', 'name' => 'Minimalist Leather Tote', 'quantity' => 284, 'available' => 268, 'reserved' => 16, 'minimum' => 30, 'updated' => 'Dec 10, 2026'],
                ['product_id' => 'PRD-1002', 'name' => 'Everyday Ceramic Mug', 'quantity' => 216, 'available' => 205, 'reserved' => 11, 'minimum' => 25, 'updated' => 'Dec 10, 2026'],
                ['product_id' => 'PRD-1003', 'name' => 'Classic Cotton Shirt', 'quantity' => 189, 'available' => 176, 'reserved' => 13, 'minimum' => 20, 'updated' => 'Dec 09, 2026'],
                ['product_id' => 'PRD-1004', 'name' => 'Wireless Travel Keyboard', 'quantity' => 42, 'available' => 38, 'reserved' => 4, 'minimum' => 50, 'updated' => 'Dec 09, 2026'],
                ['product_id' => 'PRD-1005', 'name' => 'Portable Desk Lamp', 'quantity' => 18, 'available' => 14, 'reserved' => 4, 'minimum' => 25, 'updated' => 'Dec 08, 2026'],
            ],
        ]);
    }

    public function stockIn()
    {
        return response()->view('admin.inventory.stock-in', [
            'movements' => [
                ['id' => 'MOV-8041', 'product_id' => 'PRD-1001', 'type' => 'Stock In', 'quantity' => 120, 'reason' => 'Purchase order received', 'staff_id' => 'STF-001', 'date' => 'Dec 10, 2026 09:42'],
                ['id' => 'MOV-8038', 'product_id' => 'PRD-1003', 'type' => 'Stock In', 'quantity' => 75, 'reason' => 'Supplier restock', 'staff_id' => 'STF-004', 'date' => 'Dec 09, 2026 16:18'],
                ['id' => 'MOV-8032', 'product_id' => 'PRD-1002', 'type' => 'Stock In', 'quantity' => 50, 'reason' => 'Purchase order received', 'staff_id' => 'STF-001', 'date' => 'Dec 08, 2026 11:05'],
            ],
        ]);
    }

    public function stockOut()
    {
        return response()->view('admin.inventory.stock-out', [
            'movements' => [
                ['id' => 'MOV-8040', 'product_id' => 'PRD-1002', 'type' => 'Stock Out', 'quantity' => 18, 'reason' => 'Customer order shipment', 'staff_id' => 'STF-002', 'date' => 'Dec 10, 2026 10:15'],
                ['id' => 'MOV-8039', 'product_id' => 'PRD-1001', 'type' => 'Stock Out', 'quantity' => 12, 'reason' => 'Customer order shipment', 'staff_id' => 'STF-002', 'date' => 'Dec 10, 2026 08:30'],
                ['id' => 'MOV-8035', 'product_id' => 'PRD-1005', 'type' => 'Stock Out', 'quantity' => 8, 'reason' => 'Damaged inventory', 'staff_id' => 'STF-003', 'date' => 'Dec 09, 2026 14:22'],
            ],
        ]);
    }

    public function lowStock()
    {
        return response()->view('admin.inventory.low-stock', [
            'alerts' => [
                ['product_id' => 'PRD-1005', 'name' => 'Portable Desk Lamp', 'current' => 14, 'minimum' => 25, 'status' => 'Critical', 'created' => 'Dec 10, 2026'],
                ['product_id' => 'PRD-1004', 'name' => 'Wireless Travel Keyboard', 'current' => 38, 'minimum' => 50, 'status' => 'Low', 'created' => 'Dec 10, 2026'],
                ['product_id' => 'PRD-1008', 'name' => 'Canvas Day Backpack', 'current' => 9, 'minimum' => 20, 'status' => 'Critical', 'created' => 'Dec 09, 2026'],
            ],
        ]);
    }
}
