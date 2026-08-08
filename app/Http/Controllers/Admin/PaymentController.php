<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['order.user'])->orderBy('id', 'desc');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_reference', 'like', "%{$search}%")
                  ->orWhere('external_reference', 'like', "%{$search}%")
                  ->orWhereHas('order', function ($oq) use ($search) {
                      $oq->where('order_number', 'like', "%{$search}%")
                         ->orWhereHas('user', function ($uq) use ($search) {
                             $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                         });
                  });
            });
        }

        if ($method = $request->query('payment_method')) {
            $query->where('payment_method', $method);
        }

        if ($status = $request->query('status')) {
            if ($status === 'successful') {
                $query->whereIn('status', ['successful', 'captured', 'authorized']);
            } elseif ($status === 'pending') {
                $query->whereIn('status', ['pending', 'initiated', 'qr_rendered']);
            } elseif ($status === 'failed') {
                $query->whereIn('status', ['failed', 'expired']);
            } else {
                $query->where('status', $status);
            }
        }

        $payments = $query->paginate(15)->withQueryString();

        // Payment Statistics
        $totalProcessedAmount = Payment::whereIn('status', ['successful', 'captured'])->sum('amount');
        $successfulCount = Payment::whereIn('status', ['successful', 'captured'])->count();
        $pendingCount = Payment::whereIn('status', ['pending', 'initiated', 'qr_rendered'])->count();
        $failedCount = Payment::whereIn('status', ['failed', 'expired'])->count();
        $totalTransactionsCount = Payment::count();

        $successRate = $totalTransactionsCount > 0 ? round(($successfulCount / $totalTransactionsCount) * 100, 1) : 0;

        // Payment Method breakdown
        $abaVolume = Payment::where('payment_method', 'aba_khqr')->whereIn('status', ['successful', 'captured'])->sum('amount');
        $cardVolume = Payment::where('payment_method', 'credit_card')->whereIn('status', ['successful', 'captured'])->sum('amount');
        $codVolume = Payment::where('payment_method', 'cash_on_delivery')->whereIn('status', ['successful', 'captured'])->sum('amount');

        // Analytics Chart Data
        $chartDates = collect();
        $abaDaily = collect();
        $cardDaily = collect();
        $codDaily = collect();

        for ($i = 13; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartDates->push($date->format('M d'));

            $abaDaily->push(round(Payment::where('payment_method', 'aba_khqr')->whereIn('status', ['successful', 'captured'])->whereDate('created_at', $date)->sum('amount'), 2));
            $cardDaily->push(round(Payment::where('payment_method', 'credit_card')->whereIn('status', ['successful', 'captured'])->whereDate('created_at', $date)->sum('amount'), 2));
            $codDaily->push(round(Payment::where('payment_method', 'cash_on_delivery')->whereIn('status', ['successful', 'captured'])->whereDate('created_at', $date)->sum('amount'), 2));
        }

        return view('admin.payments.index', compact(
            'payments',
            'totalProcessedAmount',
            'successfulCount',
            'pendingCount',
            'failedCount',
            'totalTransactionsCount',
            'successRate',
            'abaVolume',
            'cardVolume',
            'codVolume',
            'chartDates',
            'abaDaily',
            'cardDaily',
            'codDaily'
        ));
    }

    public function show(Payment $payment)
    {
        $payment->load(['order.user', 'order.items.product']);
        return view('admin.payments.show', compact('payment'));
    }

    public function simulate(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:successful,pending,failed',
        ]);

        $newStatus = $validated['status'];
        $payment->update([
            'status' => $newStatus,
            'payment_date' => ($newStatus === 'successful') ? now() : null,
        ]);

        // Sync order status if needed
        if ($newStatus === 'successful' && in_array($payment->order->status, ['pending', 'pending_payment'])) {
            $payment->order->update(['status' => 'completed']);
            $payment->order->logState('completed', auth()->id(), 'Order completed via payment simulation approval');
        } elseif ($newStatus === 'failed' && in_array($payment->order->status, ['pending', 'pending_payment'])) {
            $payment->order->update(['status' => 'cancelled']);
            $payment->order->logState('cancelled', auth()->id(), 'Order cancelled via payment simulation failure');
        }

        return back()->with('success', "Simulated payment status for {$payment->transaction_reference} updated to " . ucfirst($newStatus) . ".");
    }
}
