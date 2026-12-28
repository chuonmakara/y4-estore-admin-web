<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $orders = Order::with(['customer', 'payment'])
            ->withCount('items')
            ->when($status, fn ($q) => $q->where('order_status', $status))
            ->when($search, fn ($q) => $q->where(fn ($q) => $q
                ->where('order_number', 'like', "%{$search}%")
                ->orWhereHas('customer', fn ($c) => $c
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%"))))
            ->latest('order_date')
            ->paginate(10)
            ->withQueryString();

        $counts = Order::selectRaw('order_status, count(*) as total')
            ->groupBy('order_status')
            ->pluck('total', 'order_status');

        return view('admin.orders.index', compact('orders', 'counts', 'status', 'search'));
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'items.product', 'payment', 'shipment', 'cancellation', 'histories.admin']);

        return view('admin.orders.show', compact('order'));
    }

    public function confirm(Order $order)
    {
        return $this->change($order, ['pending'], 'confirmed', function (Order $order) {
            if ($order->payment?->payment_method !== 'cod' && $order->payment_status !== 'paid') {
                $this->fail('Bank transfer orders must be paid before confirming.');
            }

            foreach ($order->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item->product_id);
                if ($product->stock < $item->quantity) {
                    $this->fail("Not enough stock for {$product->name}.");
                }
                $product->decrement('stock', $item->quantity);
            }

            $order->stock_deducted = true;
            $order->confirmation()->updateOrCreate([], [
                'admin_id' => auth()->id(),
                'confirmation_status' => 'confirmed',
                'confirmation_date' => now(),
            ]);
        });
    }

    public function prepare(Order $order)
    {
        return $this->change($order, ['confirmed'], 'preparing');
    }

    public function ship(Request $request, Order $order)
    {
        $data = $request->validate([
            'shipping_provider' => 'required|string|max:100',
            'tracking_number' => 'required|string|max:100',
            'internal_note' => 'nullable|string|max:1000',
        ]);

        return $this->change($order, ['preparing'], 'shipping', function (Order $order) use ($data) {
            $order->internal_note = $data['internal_note'] ?? $order->internal_note;
            $order->shipment()->updateOrCreate([], [
                'shipping_provider' => $data['shipping_provider'],
                'tracking_number' => $data['tracking_number'],
                'shipping_status' => 'shipped',
                'shipped_date' => now(),
            ]);
        });
    }

    public function deliver(Order $order)
    {
        return $this->change($order, ['shipping'], 'delivered', function (Order $order) {
            $order->shipment?->update(['shipping_status' => 'delivered', 'delivery_date' => now()]);
        });
    }

    public function cancel(Request $request, Order $order)
    {
        $data = $request->validate(['cancellation_reason' => 'required|string|max:1000']);
        $allowed = ['pending', 'confirmed', 'preparing'];
        if ($order->payment?->payment_method === 'cod') {
            $allowed[] = 'shipping';
        }

        return $this->change($order, $allowed, 'cancelled', function (Order $order) use ($data) {
            if ($order->stock_deducted) {
                foreach ($order->items as $item) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
                $order->stock_deducted = false;
            }

            $order->cancellation()->updateOrCreate([], [
                'cancellation_reason' => $data['cancellation_reason'],
                'approved_by' => auth()->id(),
                'cancellation_date' => now(),
                'cancellation_status' => 'approved',
                'cancellation_status' => 'approved',
            ]);
        });
    }

    // Every status change goes through here, so the rules are checked on the server.
    private function change(Order $order, array $from, string $to, ?Closure $work = null)
    {
        DB::transaction(function () use ($order, $from, $to, $work) {
            $locked = Order::lockForUpdate()->findOrFail($order->id);
            $old = $locked->order_status;

            if (! in_array($old, $from)) {
                $this->fail("Cannot change an order from {$old} to {$to}.");
            }

            if ($work) {
                $work($locked);
            }

            $locked->order_status = $to;
            $locked->save();
            $locked->histories()->create([
                'old_status' => $old,
                'new_status' => $to,
                'admin_id' => auth()->id(),
            ]);
        });

        $message = "Order is now {$to}.";
        if ($to === 'cancelled' && $order->payment_status === 'paid') {
            $message .= ' This order was paid, so it needs a refund.';
        }

        return redirect()->route('orders.show', $order)->with('success', $message);
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['order' => $message]);
    }
}