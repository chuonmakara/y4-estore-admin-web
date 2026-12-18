<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(): View
    {
        $stocks = Inventory::query()
            ->with('product')
            ->orderBy('product_id')
            ->get()
            ->map(fn (Inventory $inventory) => [
                'product_id' => $inventory->product_id,
                'name' => $inventory->product->name,
                'quantity' => $inventory->quantity,
                'available' => $inventory->quantity - $inventory->reserved_quantity,
                'reserved' => $inventory->reserved_quantity,
                'minimum' => $inventory->minimum_quantity,
                'updated' => $inventory->updated_at->format('M d, Y'),
            ]);

        return view('admin.inventory.index', [
            'stocks' => $stocks,
            'products' => Product::query()
                ->whereDoesntHave('inventory')
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id', 'unique:inventories,product_id'],
            'quantity' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'reserved_quantity' => ['required', 'integer', 'min:0', 'lte:quantity', 'max:4294967295'],
            'minimum_quantity' => ['required', 'integer', 'min:0', 'max:4294967295'],
        ]);

        DB::transaction(function () use ($validated) {
            $inventory = Inventory::query()->create($validated);

            if ($inventory->quantity > 0) {
                $inventory->movements()->create([
                    'type' => 'in',
                    'quantity' => $inventory->quantity,
                    'reason' => 'Opening stock',
                    'user_id' => auth()->id(),
                ]);
            }
        });

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Opening stock saved successfully.');
    }

    public function stockIn(): View
    {
        return view('admin.inventory.stock-in', [
            'movements' => $this->movements('in'),
            'inventories' => $this->inventories(),
        ]);
    }

    public function storeStockIn(Request $request): RedirectResponse
    {
        return $this->recordMovement($request, 'in');
    }

    public function stockOut(): View
    {
        return view('admin.inventory.stock-out', [
            'movements' => $this->movements('out'),
            'inventories' => $this->inventories(),
        ]);
    }

    public function storeStockOut(Request $request): RedirectResponse
    {
        return $this->recordMovement($request, 'out');
    }

    public function lowStock(): View
    {
        $alerts = Inventory::query()
            ->with('product')
            ->whereRaw('(quantity - reserved_quantity) < minimum_quantity')
            ->orderByRaw('(quantity - reserved_quantity) asc')
            ->get()
            ->map(function (Inventory $inventory) {
                $available = $inventory->quantity - $inventory->reserved_quantity;

                return [
                    'product_id' => $inventory->product_id,
                    'name' => $inventory->product->name,
                    'current' => $available,
                    'minimum' => $inventory->minimum_quantity,
                    'status' => $available === 0 ? 'Critical' : 'Low',
                    'created' => $inventory->updated_at->format('M d, Y'),
                ];
            });

        return view('admin.inventory.low-stock', compact('alerts'));
    }

    private function inventories()
    {
        return Inventory::query()
            ->with('product')
            ->orderBy('product_id')
            ->get();
    }

    private function movements(string $type)
    {
        return InventoryMovement::query()
            ->with(['inventory.product', 'user'])
            ->where('type', $type)
            ->latest('id')
            ->get()
            ->map(fn (InventoryMovement $movement) => [
                'id' => 'MOV-'.str_pad((string) $movement->id, 6, '0', STR_PAD_LEFT),
                'product_id' => $movement->inventory->product_id,
                'product_name' => $movement->inventory->product->name,
                'type' => $movement->type === 'in' ? 'Stock In' : 'Stock Out',
                'quantity' => $movement->quantity,
                'reason' => $movement->reason,
                'staff' => $movement->user?->name ?? '—',
                'date' => $movement->created_at->format('M d, Y H:i'),
            ]);
    }

    private function recordMovement(Request $request, string $type): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:inventories,product_id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated, $type) {
            $inventory = Inventory::query()
                ->where('product_id', $validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $available = $inventory->quantity - $inventory->reserved_quantity;
            if ($type === 'in' && $validated['quantity'] > 4294967295 - $inventory->quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'The resulting stock quantity exceeds the supported limit.',
                ]);
            }

            if ($type === 'out' && $validated['quantity'] > $available) {
                throw ValidationException::withMessages([
                    'quantity' => 'The stock-out quantity cannot exceed available stock.',
                ]);
            }

            $inventory->quantity += $type === 'in' ? $validated['quantity'] : -$validated['quantity'];
            $inventory->save();
            $inventory->movements()->create([
                'type' => $type,
                'quantity' => $validated['quantity'],
                'reason' => $validated['reason'],
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()
            ->route($type === 'in' ? 'inventory.stock-in' : 'inventory.stock-out')
            ->with('success', $type === 'in' ? 'Stock received successfully.' : 'Stock removed successfully.');
    }
}
