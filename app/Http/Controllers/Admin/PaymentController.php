<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $method = $request->query('method');
        $search = $request->query('search');

        $payments = $this->filtered($request)->paginate(10)->withQueryString();

        $counts = [];
        foreach (['', 'paid', 'pending', 'failed', 'refunded'] as $key) {
            $counts[$key] = Order::has('payment')
                ->when($key, fn ($q) => $this->byStatus($q, $key))
                ->count();
        }

        $paidTotal = Order::where('payment_status', 'paid')
            ->where('order_date', '>=', now()->subDays(30))
            ->sum('total_amount');
        $pendingTotal = $this->byStatus(Order::has('payment'), 'pending')->sum('total_amount');

        return view('admin.payments.index', compact(
            'payments', 'counts', 'status', 'method', 'search', 'paidTotal', 'pendingTotal'
        ));
    }

    public function export(Request $request)
    {
        $payments = $this->filtered($request)->get();

        return response()->streamDownload(function () use ($payments) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Order', 'Customer', 'Method', 'Reference', 'Status', 'Amount'], ',', '"', '');

            foreach ($payments as $payment) {
                $row = [
                    $payment->order->order_number,
                    $payment->order->customer?->name,
                    $payment->payment_method,
                    $payment->transaction_reference,
                    $payment->order->payment_status,
                    $payment->order->total_amount,
                ];
                // Stop spreadsheet programs from running a value as a formula.
                $row = array_map(fn ($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'".$v : $v, $row);
                fputcsv($out, $row, ',', '"', '');
            }

            fclose($out);
        }, 'payments.csv');
    }

    private function filtered(Request $request)
    {
        $status = $request->query('status');
        $method = $request->query('method');
        $search = $request->query('search');

        return Payment::with('order.customer')
            ->when($method, fn ($q) => $q->where('payment_method', $method))
            ->when($status, fn ($q) => $q->whereHas('order', fn ($o) => $this->byStatus($o, $status)))
            ->when($search, fn ($q) => $q->where(fn ($q) => $q
                ->where('transaction_reference', 'like', "%{$search}%")
                ->orWhereHas('order', fn ($o) => $o
                    ->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%")))))
            ->latest('id');
    }

    private function byStatus($query, string $status)
    {
        if ($status === 'pending') {
            return $query->whereIn('payment_status', ['unpaid', 'pending_verification'])
                ->where('order_status', '!=', 'cancelled');
        }

        return $query->where('payment_status', $status);
    }

    // Payment Management detail
    public function show(Payment $payment)
{
    $payment->load(['order.customer', 'approvals.admin']);

    return view('admin.payments.show', compact('payment'));
}

public function verify(Payment $payment)
{
    return $this->change($payment, 'Payment verified.', function (Payment $p) {
        $this->requireBankPending($p, 'pending');
        $p->update(['verification_status' => 'verified']);
    });
}

public function approve(Request $request, Payment $payment)
{
    $data = $request->validate(['note' => 'nullable|string|max:1000']);

    return $this->change($payment, 'Payment approved.', function (Payment $p) use ($data) {
        $this->requireBankPending($p, 'verified');
        $p->order->update(['payment_status' => 'paid']);
        $this->record($p, 'approved', $data['note'] ?? null);
    });
}

public function reject(Request $request, Payment $payment)
{
    $data = $request->validate(['note' => 'required|string|max:1000']);

    return $this->change($payment, 'Payment rejected.', function (Payment $p) use ($data) {
        $this->requireBankPending($p, $p->verification_status);
        $p->update(['verification_status' => 'rejected']);
        $p->order->update(['payment_status' => 'failed']);
        $this->record($p, 'rejected', $data['note']);
    });
}

public function markCashReceived(Payment $payment)
{
    return $this->change($payment, 'Cash received.', function (Payment $p) {
        if ($p->payment_method !== 'cod' || $p->order->order_status !== 'delivered' || $p->order->payment_status !== 'unpaid') {
            $this->fail('Only a delivered, unpaid COD order can receive cash.');
        }

        $p->update([
            'collected_amount' => $p->order->total_amount,
            'collected_at' => now(),
            'collected_by' => auth()->id(),
        ]);
        $p->order->update(['payment_status' => 'paid']);
    });
}

public function refund(Request $request, Payment $payment)
{
    $data = $request->validate([
        'amount' => 'required|numeric|min:0.01',
        'refund_reason' => 'required|string|max:1000',
    ]);

    return $this->change($payment, 'Refund recorded.', function (Payment $p) use ($data) {
        $left = round($p->order->total_amount - $p->refunded_amount, 2);
        $amount = round($data['amount'], 2);

        if ($p->order->payment_status !== 'paid' || $amount > $left) {
            $this->fail("You can refund a paid order, up to \${$left}.");
        }

        $p->update([
            'refunded_amount' => $p->refunded_amount + $amount,
            'refunded_at' => now(),
            'refund_reason' => $data['refund_reason'],
        ]);

        if ($amount == $left) {
            $p->order->update(['payment_status' => 'refunded']);
        }
    });
}

private function change(Payment $payment, string $message, Closure $work)
{
    DB::transaction(function () use ($payment, $work) {
        $locked = Payment::lockForUpdate()->findOrFail($payment->id);
        $locked->setRelation('order', Order::lockForUpdate()->findOrFail($locked->order_id));
        $work($locked);
    });

    return redirect()->route('payments.show', $payment)->with('success', $message);
}

private function requireBankPending(Payment $p, ?string $verification): void
{
    if ($p->payment_method !== 'bank_transfer'
        || $p->order->order_status === 'cancelled'
        || $p->order->payment_status !== 'pending_verification'
        || $p->verification_status !== $verification) {
        $this->fail('This action is not allowed for this payment.');
    }
}

private function record(Payment $p, string $status, ?string $note): void
{
    $p->approvals()->create([
        'admin_id' => auth()->id(),
        'approval_status' => $status,
        'approval_date' => now(),
        'note' => $note,
    ]);
}

private function fail(string $message): never
{
    throw ValidationException::withMessages(['payment' => $message]);
}
}