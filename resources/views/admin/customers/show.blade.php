@extends('layouts.admin')

@section('content')
<style>{!! file_get_contents(resource_path('views/admin/orders/styleOrder.css')) !!}</style>
<style>{!! file_get_contents(resource_path('views/admin/payments/stylePayment.css')) !!}</style>

@php $active = $customer->account_status === 'active'; @endphp

<div class="om">
    <p><a href="{{ route('customers.index') }}">← Back to customers</a></p>

    <div class="om-top">
        <h1>{{ $customer->name }}</h1>
        <span class="om-badge {{ $active ? 'b-paid' : 'b-cancelled' }}">{{ $customer->account_status }}</span>
    </div>

    @if (session('success'))
        <div class="om-alert">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="om-alert error">{{ $errors->first() }}</div>
    @endif

    <div class="pm-stats">
        <div class="om-box">Total orders<strong>{{ $totalOrders }}</strong></div>
        <div class="om-box">Total spending<strong>${{ number_format($totalSpent, 2) }}</strong></div>
        <div class="om-box">Last order<strong>{{ $recentOrders->first()?->order_date->format('d M Y') ?? '-' }}</strong></div>
    </div>

    <div class="om-grid">
        <div>
            <div class="om-box">
                <h2>Account Info</h2>
                <div class="om-line"><span>Email</span><span>{{ $customer->email }}</span></div>
                <div class="om-line"><span>Phone</span><span>{{ $customer->phone ?? '-' }}</span></div>
                <div class="om-line"><span>Joined</span><span>{{ $customer->created_at?->format('d M Y') }}</span></div>
                @unless ($active)
                    <div class="om-line"><span>Disabled because</span><span>{{ $customer->deactivation_reason }}</span></div>
                @endunless
            </div>

            <div class="om-box">
                <h2>Recent Orders</h2>
                @forelse ($recentOrders as $order)
                    <div class="om-line">
                        <a class="om-id" href="{{ route('orders.show', $order) }}">#{{ $order->order_number }}</a>
                        <span class="om-badge b-{{ $order->order_status }}">{{ $order->order_status }}</span>
                        <span>${{ number_format($order->total_amount, 2) }}</span>
                    </div>
                @empty
                    <span class="om-muted">No orders yet.</span>
                @endforelse
            </div>
        </div>

        <div class="om-box">
            <h2>Account Actions</h2>

            @if ($active)
                <form method="POST" action="{{ route('customers.disable', $customer) }}" onsubmit="return confirm('Disable this account?')">
                    @csrf
                    <input class="om-input" name="reason" placeholder="Reason" required>
                    <button class="om-btn danger">Disable Account</button>
                </form>
            @else
                <form method="POST" action="{{ route('customers.enable', $customer) }}">
                    @csrf
                    <button class="om-btn">Enable Account</button>
                </form>
            @endif

            <form method="POST" action="{{ route('customers.reset', $customer) }}" style="margin-top:12px">
                @csrf
                <button class="om-btn">Send Password Reset Link</button>
            </form>
        </div>
    </div>
</div>
@endsection