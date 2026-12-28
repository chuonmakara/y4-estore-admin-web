@extends('layouts.admin')

@section('content')
<style>{!! file_get_contents(resource_path('views/admin/orders/styleOrder.css')) !!}</style>
<style>{!! file_get_contents(resource_path('views/admin/payments/stylePayment.css')) !!}</style>

<div class="om">
    <h1>Customer Management</h1>

    <div class="pm-stats">
        <div class="om-box">Total customers<strong>{{ $counts[''] }}</strong></div>
        <div class="om-box">New this week<strong>{{ $newThisWeek }}</strong></div>
    </div>

    <form method="GET" action="{{ route('customers.index') }}">
        <input type="hidden" name="status" value="{{ $status }}">
        <input class="om-search" name="search" value="{{ $search }}" placeholder="Search name, email, phone...">
    </form>

    <div class="om-tabs">
        @foreach (['' => 'All', 'active' => 'Active', 'disabled' => 'Disabled'] as $key => $label)
            <a class="om-tab {{ $status == $key ? 'on' : '' }}" href="{{ route('customers.index', ['status' => $key, 'search' => $search]) }}">
                {{ $label }} ({{ $counts[$key] }})
            </a>
        @endforeach
    </div>

    <div class="om-card">
        <div class="om-row om-head">
            <span>Customer</span><span>Email</span><span>Orders</span><span>Joined</span><span class="om-total">Status</span>
        </div>

        @forelse ($customers as $customer)
            <div class="om-row">
                <div>
                    <a class="om-id" href="{{ route('customers.show', $customer) }}">{{ $customer->name }}</a>
                    <span class="om-muted">{{ $customer->phone }}</span>
                </div>
                <span>{{ $customer->email }}</span>
                <span>{{ $customer->orders_count }}</span>
                <span>{{ $customer->created_at?->format('d M Y') }}</span>
                <div class="om-total">
                    <span class="om-badge {{ $customer->account_status === 'active' ? 'b-paid' : 'b-cancelled' }}">{{ $customer->account_status }}</span>
                </div>
            </div>
        @empty
            <div class="om-empty">No customers found.</div>
        @endforelse
    </div>

    @if ($customers->hasPages())
        <div class="om-pages">
            @if ($customers->onFirstPage()) <span></span> @else <a class="om-tab" href="{{ $customers->previousPageUrl() }}">← Previous</a> @endif
            <span>Page {{ $customers->currentPage() }} of {{ $customers->lastPage() }}</span>
            @if ($customers->hasMorePages()) <a class="om-tab" href="{{ $customers->nextPageUrl() }}">Next →</a> @else <span></span> @endif
        </div>
    @endif
</div>
@endsection