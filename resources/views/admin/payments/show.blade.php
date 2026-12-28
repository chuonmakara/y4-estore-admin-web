@extends('layouts.admin')

@section('content')
<style>{!! file_get_contents(resource_path('views/admin/orders/styleOrder.css')) !!}</style>

@php
    $order = $payment->order;
    $isCod = $payment->payment_method === 'cod';
    $pending = ! $isCod && $order->payment_status === 'pending_verification' && $order->order_status !== 'cancelled';
    $left = $order->total_amount - $payment->refunded_amount;
@endphp

<div class="om">
    <p><a href="{{ route('payments.index') }}">← Back to payments</a></p>

    <div class="om-top">
        <h1>Payment #{{ $order->order_number }}</h1>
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
                <h2>Transaction</h2>
                <div class="om-line"><span>Customer</span><span>{{ $order->customer?->name }}</span></div>
                <div class="om-line"><span>Method</span><span>{{ $isCod ? 'COD' : 'Bank transfer' }}</span></div>
                <div class="om-line"><span>Amount</span><strong>${{ number_format($order->total_amount, 2) }}</strong></div>
                <div class="om-line"><span>Order</span><a class="om-id" href="{{ route('orders.show', $order) }}">View order →</a></div>
                @if ($isCod && $payment->collected_at)
                    <div class="om-line"><span>Cash received</span><span>{{ $payment->collected_at->timezone('Asia/Phnom_Penh')->format('d M Y, H:i') }}</span></div>
                @endif
                @if (! $isCod)
                    <div class="om-line"><span>Reference</span><span>{{ $payment->transaction_reference ?? '-' }}</span></div>
                    <div class="om-line"><span>Verification</span><span>{{ $payment->verification_status ?? 'not submitted' }}</span></div>
                @endif
                @if ($payment->refunded_amount > 0)
                    <div class="om-line"><span>Refunded</span><span>${{ number_format($payment->refunded_amount, 2) }} ({{ $payment->refund_reason }})</span></div>
                @endif
            </div>

            @if (! $isCod)
                <div class="om-box">
                    <h2>Payment Proof</h2>
                    @if ($payment->payment_proof)
                        <img style="max-width:100%;border-radius:12px" src="{{ asset('storage/'.$payment->payment_proof) }}" alt="Payment proof">
                    @else
                        <span class="om-muted">No proof uploaded.</span>
                    @endif
                </div>
            @endif

            @if ($payment->approvals->isNotEmpty())
                <div class="om-box">
                    <h2>Approval History</h2>
                    @foreach ($payment->approvals as $approval)
                        <div class="om-line">
                            <span>{{ ucfirst($approval->approval_status) }} {{ $approval->note }}</span>
                            <span>{{ $approval->admin?->name }} · {{ $approval->approval_date->timezone('Asia/Phnom_Penh')->format('d M Y, H:i') }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            @if ($pending)
                <div class="om-box">
                    <h2>Bank Transfer</h2>
                    @if ($payment->verification_status === 'pending')
                        <form method="POST" action="{{ route('payments.verify', $payment) }}">
                            @csrf
                            <button class="om-btn">Verify</button>
                        </form>
                    @elseif ($payment->verification_status === 'verified')
                        <form method="POST" action="{{ route('payments.approve', $payment) }}">
                            @csrf
                            <textarea class="om-input" name="note" placeholder="Note (optional)"></textarea>
                            <button class="om-btn">Approve</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('payments.reject', $payment) }}" style="margin-top:12px" onsubmit="return confirm('Reject this payment?')">
                        @csrf
                        <textarea class="om-input" name="note" placeholder="Reason for rejecting" required></textarea>
                        <button class="om-btn danger">Reject</button>
                    </form>
                </div>
            @endif

            @if ($isCod && $order->payment_status === 'unpaid')
                <div class="om-box">
                    <h2>Cash on Delivery</h2>
                    @if ($order->order_status === 'delivered')
                        <form method="POST" action="{{ route('payments.cash', $payment) }}" onsubmit="return confirm('Cash received?')">
                            @csrf
                            <button class="om-btn">Mark Cash Received</button>
                        </form>
                    @else
                        <span class="om-muted">Available after the order is delivered.</span>
                    @endif
                </div>
            @endif

            @if ($order->payment_status === 'paid')
                <div class="om-box">
                    <h2>Refund</h2>
                    <form method="POST" action="{{ route('payments.refund', $payment) }}" onsubmit="return confirm('Record this refund?')">
                        @csrf
                        <input class="om-input" type="number" step="0.01" min="0.01" max="{{ $left }}" name="amount" value="{{ number_format($left, 2, '.', '') }}" required>
                        <textarea class="om-input" name="refund_reason" placeholder="Reason" required></textarea>
                        <button class="om-btn danger">Refund</button>
                    </form>
                    <span class="om-muted">This only records the refund. Send the money back yourself.</span>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection