<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $base = fn () => Customer::where('role', 'customer');

        $customers = $base()
            ->withCount('orders')
            ->when($status, fn ($q) => $q->where('account_status', $status))
            ->when($search, fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $counts = [
            '' => $base()->count(),
            'active' => $base()->where('account_status', 'active')->count(),
            'disabled' => $base()->where('account_status', 'disabled')->count(),
        ];
        $newThisWeek = $base()->where('created_at', '>=', now()->subWeek())->count();

        return view('admin.customers.index', compact('customers', 'counts', 'newThisWeek', 'search', 'status'));
    }

    public function show(Customer $customer)
    {
        $this->onlyCustomer($customer);

        $totalOrders = $customer->orders()->count();
        $paid = $customer->orders()->where('payment_status', 'paid');
        $refunded = Payment::whereIn('order_id', (clone $paid)->pluck('id'))->sum('refunded_amount');
        $totalSpent = $paid->sum('total_amount') - $refunded;
        $recentOrders = $customer->orders()->latest('order_date')->take(5)->get();

        return view('admin.customers.show', compact('customer', 'totalOrders', 'totalSpent', 'recentOrders'));
    }

    public function disable(Request $request, Customer $customer)
    {
        $data = $request->validate(['reason' => 'required|string|max:255']);

        return $this->setStatus($customer, 'disabled', $data['reason']);
    }

    public function enable(Customer $customer)
    {
        return $this->setStatus($customer, 'active', null);
    }

    public function sendResetLink(Customer $customer)
    {
        $this->onlyCustomer($customer);

        if (! Route::has('password.reset')) {
            return back()->withErrors(['reset' => 'This project has no password reset page yet.']);
        }

        $result = Password::sendResetLink(['email' => $customer->email]);

        return $result === Password::RESET_LINK_SENT
            ? back()->with('success', 'Password reset link sent.')
            : back()->withErrors(['reset' => __($result)]);
    }

    private function setStatus(Customer $customer, string $status, ?string $reason)
    {
        $this->onlyCustomer($customer);

        $customer->forceFill([
            'account_status' => $status,
            'deactivation_reason' => $reason,
            'status_updated_at' => now(),
        ])->save();

        return back()->with('success', "Account is now {$status}.");
    }

    private function onlyCustomer(Customer $customer): void
    {
        abort_unless($customer->role === 'customer', 404);
    }
}