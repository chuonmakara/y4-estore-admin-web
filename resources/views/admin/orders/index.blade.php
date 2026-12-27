@extends('layouts.admin')

@section('content')
 
<style>{!! file_get_contents(resource_path('views/admin/orders/styleOrder.css')) !!}</style>

<div class="om">
    <h1>Order Management</h1>

    <form id="om-search-form" method="GET" action="{{ route('orders.index') }}">
        <input type="hidden" name="status" value="{{ $status }}">
        <input class="om-search" name="search" value="{{ $search }}" placeholder="Search by order number, name, phone...">
    </form>

    <div class="om-tabs">
        @foreach (['' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'preparing' => 'Preparing',
                   'shipping' => 'Shipping', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'] as $key => $label)
            <a class="om-tab {{ $status == $key ? 'on' : '' }}" href="{{ route('orders.index', ['status' => $key, 'search' => $search]) }}">
                {{ $label }} ({{ $key ? ($counts[$key] ?? 0) : $counts->sum() }})
            </a>
        @endforeach
    </div>

    <div class="om-card">
        <div class="om-row om-head">
            <span>Order</span><span>Customer</span><span>Status</span><span>Payment</span><span class="om-total">Total</span>
        </div>

        @forelse ($orders as $order)
            <div class="om-row">
                <div>
                    <a href="{{ route('orders.show', $order) }}"><span class="om-id">#{{ $order->order_number }}</span></a>
                    <span class="om-muted">{{ \Carbon\Carbon::parse($order->order_date)->diffForHumans() }}</span>
                </div>
                <div>
                    <strong>{{ $order->customer?->name }}</strong>
                    <span class="om-muted">{{ $order->items_count }} items · {{ $order->customer?->phone }}</span>
                </div>
                <div><span class="om-badge b-{{ $order->order_status }}">{{ $order->order_status }}</span></div>
                <div>
                    <span class="om-badge b-{{ $order->payment_status }}">{{ str_replace('_', ' ', $order->payment_status) }}</span>
                    <span class="om-muted">{{ $order->payment?->payment_method === 'cod' ? 'COD' : 'Bank transfer' }}</span>
                </div>
                <div class="om-total">${{ number_format($order->total_amount, 2) }}</div>
            </div>
        @empty
            <div class="om-empty">No orders found.</div>
        @endforelse
    </div>

    @if ($orders->hasPages())
        <div class="om-pages">
            @if ($orders->onFirstPage()) <span></span> @else <a class="om-tab" href="{{ $orders->previousPageUrl() }}">← Previous</a> @endif
            <span>Page {{ $orders->currentPage() }} of {{ $orders->lastPage() }}</span>
            @if ($orders->hasMorePages()) <a class="om-tab" href="{{ $orders->nextPageUrl() }}">Next →</a> @else <span></span> @endif
        </div>
    @endif
</div>

<script>{!! file_get_contents(resource_path('views/admin/orders/scriptOrder.js')) !!}</script>
@endsection