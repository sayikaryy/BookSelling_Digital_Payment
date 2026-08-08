<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentLedgerEntry;
use App\Models\InventoryReservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function generateQr(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_uuid' => 'required|string|exists:orders,order_uuid',
            'payment_method' => 'required|string|in:qr_code,credit_card,bank_transfer,wallet',
        ]);

        $order = Order::where('order_uuid', $validated['order_uuid'])->firstOrFail();

        if ($order->user_id !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Order does not belong to the authenticated user.',
            ], 403);
        }

        if ($order->status !== 'pending_payment') {
            return response()->json([
                'status' => 'error',
                'message' => "Order status '{$order->status}' is not eligible for QR payment generation.",
            ], 422);
        }

        $existingPayment = Payment::where('order_id', $order->id)
            ->whereIn('status', ['initiated', 'qr_rendered', 'pending', 'authorized'])
            ->first();

        if ($existingPayment && $existingPayment->expires_at && $existingPayment->expires_at->isFuture()) {
            return response()->json([
                'status' => 'success',
                'payment' => $this->formatPayment($existingPayment),
            ]);
        }

        if ($existingPayment) {
            $existingPayment->update(['status' => 'expired']);
        }

        $expiresAt = now()->addMinutes(5);
        $qrPayload = $this->generateKhqrPayload(
            $order->order_number,
            $order->total_amount,
            $order->currency
        );

        $payment = Payment::create([
            'payment_uuid' => (string) Str::uuid(),
            'order_id' => $order->id,
            'gateway_name' => 'khqr_bakong',
            'transaction_reference' => 'TRX-' . strtoupper(Str::random(8)),
            'payment_method' => $validated['payment_method'],
            'amount' => $order->total_amount,
            'currency' => $order->currency,
            'status' => 'initiated',
            'qr_payload' => $qrPayload,
            'raw_request_payload' => $validated,
            'expires_at' => $expiresAt,
        ]);

        return response()->json([
            'status' => 'success',
            'payment' => $this->formatPayment($payment),
        ], 201);
    }

    public function status(string $uuid): JsonResponse
    {
        $payment = Payment::where('payment_uuid', $uuid)->firstOrFail();

        if ($payment->order->user_id !== request()->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.',
            ], 403);
        }

        $response = [
            'payment_uuid' => $payment->payment_uuid,
            'transaction_reference' => $payment->transaction_reference,
            'amount' => $payment->amount,
            'currency' => $payment->currency,
            'status' => $payment->status,
            'expires_at' => $payment->expires_at,
            'created_at' => $payment->created_at,
        ];

        if ($payment->status === 'captured') {
            $response['captured_at'] = $payment->captured_at;
            $response['order'] = [
                'order_uuid' => $payment->order->order_uuid,
                'order_number' => $payment->order->order_number,
                'total_amount' => $payment->order->total_amount,
                'currency' => $payment->order->currency,
                'status' => $payment->order->status,
            ];
        }

        return response()->json([
            'status' => 'success',
            'data' => $response,
        ]);
    }

    public function simulateScan(string $uuid): JsonResponse
    {
        $payment = Payment::where('payment_uuid', $uuid)->firstOrFail();

        if ($payment->order->user_id !== request()->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.',
            ], 403);
        }

        if ($payment->status === 'captured') {
            return response()->json([
                'status' => 'success',
                'message' => 'Payment already captured.',
                'payment' => $this->formatPayment($payment),
            ]);
        }

        if (!in_array($payment->status, ['initiated', 'qr_rendered', 'pending', 'authorized'])) {
            return response()->json([
                'status' => 'error',
                'message' => "Payment status '{$payment->status}' cannot be simulated.",
            ], 422);
        }

        DB::transaction(function () use ($payment) {
            $payment->update([
                'status' => 'captured',
                'external_reference' => 'SIM-' . Str::random(16),
                'captured_at' => now(),
            ]);

            $order = $payment->order;
            $order->update(['status' => 'paid']);
            $order->logState('paid', null, 'Payment simulated via test mode');

            PaymentLedgerEntry::create([
                'order_id' => $order->id,
                'payment_id' => $payment->id,
                'entry_type' => 'debit_charge',
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'description' => 'Payment captured (simulated test mode)',
                'created_at' => now(),
            ]);

            InventoryReservation::whereIn('product_id', $order->items->pluck('product_id'))
                ->where('user_id', $order->user_id)
                ->where('status', 'active')
                ->update(['status' => 'converted']);
        });

        $payment->refresh();

        return response()->json([
            'status' => 'success',
            'message' => 'Payment simulated successfully.',
            'payment' => $this->formatPayment($payment),
        ]);
    }

    private function formatPayment(Payment $payment): array
    {
        return [
            'payment_uuid' => $payment->payment_uuid,
            'transaction_reference' => $payment->transaction_reference,
            'amount' => $payment->amount,
            'currency' => $payment->currency,
            'qr_payload' => $payment->qr_payload,
            'expires_at' => $payment->expires_at,
            'status' => $payment->status,
        ];
    }

    private function generateKhqrPayload(
        string $orderNumber,
        string $amount,
        string $currency,
    ): string {
        $timestamp = now()->format('YmdHis');
        $merchantId = strtoupper(Str::random(8));

        $fields = [
            '00' => '01',
            '01' => '12',
            '26' => '00',
            '52' => '0000',
            '53' => ($currency === 'USD' ? '840' : '116'),
            '54' => $amount,
            '58' => 'KH',
            '59' => 'STORE_INC',
            '60' => 'PHNOM_PENH',
            '61' => $timestamp,
            '62' => '00' . str_pad(strlen($orderNumber), 2, '0', STR_PAD_LEFT) . $orderNumber,
            '63' => $merchantId,
        ];

        $payload = '';
        foreach ($fields as $id => $value) {
            $len = str_pad(strlen($value), 2, '0', STR_PAD_LEFT);
            $payload .= $id . $len . $value;
        }

        $payload .= '6304';
        $checksum = strtoupper(substr(hash('sha256', $payload), 0, 8));

        return $payload . $checksum;
    }
}
