@extends('layouts.admin')

@section('content')
<style>{!! file_get_contents(resource_path('views/admin/orders/styleOrder.css')) !!}</style>
<style>{!! file_get_contents(resource_path('views/admin/payments/stylePayment.css')) !!}</style>

<div class="om">
    <div class="om-top">
        <h1>Payment Management</h1>
        <a class="om-tab" href="{{ route('payments.export', request()->query()) }}">Export CSV</a>
    </div>

    <div class="pm-stats">
        <div class="om-box">Paid orders, last 30 days<strong>${{ number_format($paidTotal, 2) }}</strong></div>
        <div class="om-box">Waiting for payment<strong>${{ number_format($pendingTotal, 2) }}</strong></div>
    </div>

    <form method="GET" action="{{ route('payments.index') }}" class="pm-filter">
        <input type="hidden" name="status" value="{{ $status }}">
        <input class="om-search" name="search" value="{{ $search }}" placeholder="Search order, name, reference...">
        <select class="om-search pm-select" name="method" onchange="this.form.submit()">
            <option value="">All methods</option>
            <option value="cod" @selected($method === 'cod')>COD</option>
            <option value="bank_transfer" @selected($method === 'bank_transfer')>Bank transfer</option>
        </select>
    </form>

    <div class="om-tabs">
        @foreach (['' => 'All', 'paid' => 'Paid', 'pending' => 'Pending', 'failed' => 'Failed', 'refunded' => 'Refunded'] as $key => $label)
            <a class="om-tab {{ $status == $key ? 'on' : '' }}"
               href="{{ route('payments.index', ['status' => $key, 'method' => $method, 'search' => $search]) }}">
                {{ $label }} ({{ $counts[$key] }})
            </a>
        @endforeach
    </div>

    <div class="om-card">
        <div class="om-row om-head">
            <span>Order</span><span>Customer</span><span>Method</span><span>Status</span><span class="om-total">Amount</span>
        </div>

        @forelse ($payments as $payment)
            <div class="om-row">
                <div>
                    <a href="{{ route('payments.show', $payment) }}"><span class="om-id">#{{ $payment->order->order_number }}</span></a>
                    <span class="om-muted">{{ $payment->order->order_date->timezone('Asia/Phnom_Penh')->format('d M Y, H:i') }}</span>
                </div>
                <strong>{{ $payment->order->customer?->name }}</strong>
                <div>
                    {{ $payment->payment_method === 'cod' ? 'COD' : 'Bank transfer' }}
                    <span class="om-muted">{{ $payment->transaction_reference }}</span>
                </div>
                <div><span class="om-badge b-{{ $payment->order->payment_status }}">{{ str_replace('_', ' ', $payment->order->payment_status) }}</span></div>
                <div class="om-total">${{ number_format($payment->order->total_amount, 2) }}</div>
            </div>
        @empty
            <div class="om-empty">No payments found.</div>
        @endforelse
    </div>

    @if ($payments->hasPages())
        <div class="om-pages">
            @if ($payments->onFirstPage()) <span></span> @else <a class="om-tab" href="{{ $payments->previousPageUrl() }}">← Previous</a> @endif
            <span>Page {{ $payments->currentPage() }} of {{ $payments->lastPage() }}</span>
            @if ($payments->hasMorePages()) <a class="om-tab" href="{{ $payments->nextPageUrl() }}">Next →</a> @else <span></span> @endif
        </div>
    @endif
</div>
@endsection