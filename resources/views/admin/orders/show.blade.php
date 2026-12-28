@extends('layouts.admin')

@section('content')
<style>{!! file_get_contents(resource_path('views/admin/orders/styleOrder.css')) !!}</style>

@php
    $status = $order->order_status;
    $isCod = $order->payment?->payment_method === 'cod';
    $steps = ['pending', 'confirmed', 'preparing', 'shipping', 'delivered'];
    $current = array_search($status, $steps);
    $canCancel = in_array($status, ['pending', 'confirmed', 'preparing']) || ($status === 'shipping' && $isCod);
@endphp

<div class="om">
    <h1>Order Detail</h1>
    <p><a href="{{ route('orders.index') }}">← Back to orders</a></p>

    <div class="om-top">
        <h1>#{{ $order->order_number }}</h1>
        <span class="om-badge b-{{ $status }}">{{ $status }}</span>
        <span class="om-badge b-{{ $order->payment_status }}">{{ str_replace('_', ' ', $order->payment_status) }}</span>
    </div>

    @if (session('success'))
        <div class="om-alert">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="om-alert error">{{ $errors->first() }}</div>
    @endif

    <div class="om-grid">
        <div>
            <div class="om-box">
                <h2>Order Progress</h2>
                @if ($status === 'cancelled')
                    <p>Cancelled: {{ $order->cancellation?->cancellation_reason }}</p>
                @else
                    <div class="om-steps">
                        @foreach ($steps as $i => $step)
                            <div class="om-step {{ $i <= $current ? 'done' : '' }}">{{ $step }}</div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="om-box">
                <h2>Items</h2>
                @foreach ($order->items as $item)
    @php $image = 'images/products/'.$item->product?->sku.'.jpg'; @endphp
    <div class="om-line om-item">
        @if (file_exists(public_path($image)))
            <img class="om-img" src="{{ asset($image) }}" alt="{{ $item->product?->name }}">
        @else
            <div class="om-img"></div>
        @endif
        <span class="om-name">{{ $item->product?->name }} × {{ $item->quantity }}</span>
        <span>${{ number_format($item->unit_price * $item->quantity, 2) }}</span>
    </div>
@endforeach
                <div class="om-line"><strong>Total</strong><strong>${{ number_format($order->total_amount, 2) }}</strong></div>
            </div>

            <div class="om-box">
                <h2>Status History</h2>
                @foreach ($order->histories->sortBy('id') as $history)
                    <div class="om-line">
                        <span class="om-badge b-{{ $history->new_status }}">{{ $history->new_status }}</span>
                        <span>{{ $history->admin?->name ?? 'System' }} · {{ $history->created_at?->timezone('Asia/Phnom_Penh')->format('d M Y, H:i') }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            <div class="om-box">
                <h2>Customer</h2>
                <strong>{{ $order->customer?->name }}</strong>
                <span class="om-muted">{{ $order->customer?->phone }}</span>
                <span class="om-muted">{{ $order->customer?->email }}</span>
                <span class="om-muted">Payment: {{ $isCod ? 'COD' : 'Bank transfer' }}</span>
            </div>

            @if ($order->shipment)
                <div class="om-box">
                    <h2>Shipping</h2>
                    <span class="om-muted">{{ $order->shipment->shipping_provider }}</span>
                    <strong>{{ $order->shipment->tracking_number }}</strong>
                </div>
            @endif

            @if ($order->internal_note)
                <div class="om-box">
                    <h2>Internal Note</h2>
                    {{ $order->internal_note }}
                </div>
            @endif

            @if (in_array($status, ['pending', 'confirmed', 'preparing', 'shipping']))
                <div class="om-box">
                    <h2>Actions</h2>

                    @if ($status === 'pending')
                        <form method="POST" action="{{ route('orders.confirm', $order) }}">
                            @csrf
                            <button class="om-btn">Confirm Order</button>
                        </form>
                    @elseif ($status === 'confirmed')
                        <form method="POST" action="{{ route('orders.prepare', $order) }}">
                            @csrf
                            <button class="om-btn">Start Preparing</button>
                        </form>
                    @elseif ($status === 'preparing')
                        <form method="POST" action="{{ route('orders.ship', $order) }}">
                            @csrf
                            <input class="om-input" name="shipping_provider" value="{{ old('shipping_provider') }}" placeholder="Shipping provider" required>
                            <input class="om-input" name="tracking_number" value="{{ old('tracking_number') }}" placeholder="Tracking number" required>
                            <textarea class="om-input" name="internal_note" placeholder="Internal note (optional)">{{ old('internal_note') }}</textarea>
                            <button class="om-btn">Mark as Shipping</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('orders.deliver', $order) }}">
                            @csrf
                            <button class="om-btn">Mark as Delivered</button>
                        </form>
                    @endif
                </div>
            @endif

            @if ($canCancel)
                <div class="om-box">
                    <h2>Cancel Order</h2>
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Cancel this order?')">
                        @csrf
                        <textarea class="om-input" name="cancellation_reason" placeholder="Reason" required></textarea>
                        <button class="om-btn danger">Cancel Order</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection