<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GatewayWebhookLog;
use App\Models\Payment;
use App\Models\PaymentLedgerEntry;
use App\Models\InventoryReservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WebhookController extends Controller
{
    public function receive(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'event_id' => 'required|string',
            'event_type' => 'required|string',
            'gateway_name' => 'required|string',
            'data' => 'required|array',
            'data.transaction_reference' => 'required|string',
            'data.external_reference' => 'nullable|string',
            'data.amount' => 'required|numeric',
            'data.currency' => 'required|string|size:3',
            'data.paid_at' => 'required|date',
        ]);

        $existingLog = GatewayWebhookLog::where('gateway_name', $validated['gateway_name'])
            ->where('idempotency_event_id', $validated['event_id'])
            ->first();

        if ($existingLog) {
            $existingLog->update(['processing_status' => 'ignored']);

            return response()->json([
                'status' => 'processed',
                'event_id' => $validated['event_id'],
            ], 200);
        }

        $webhookLog = GatewayWebhookLog::create([
            'gateway_name' => $validated['gateway_name'],
            'event_type' => $validated['event_type'],
            'idempotency_event_id' => $validated['event_id'],
            'http_headers' => $request->headers->all(),
            'payload' => $request->all(),
            'processing_status' => 'unprocessed',
            'created_at' => now(),
        ]);

        try {
            if ($validated['event_type'] === 'payment.captured') {
                $this->handlePaymentCaptured($validated['data']);
            }

            $webhookLog->update([
                'processing_status' => 'processed',
                'processed_at' => now(),
            ]);
        } catch (\Throwable $e) {
            $webhookLog->update([
                'processing_status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            throw $e;
        }

        return response()->json([
            'status' => 'processed',
            'event_id' => $validated['event_id'],
        ]);
    }

    private function handlePaymentCaptured(array $data): void
    {
        DB::transaction(function () use ($data) {
            $payment = Payment::where('transaction_reference', $data['transaction_reference'])
                ->firstOrFail();

            if ($payment->status === 'captured') {
                return;
            }

            $payment->update([
                'status' => 'captured',
                'external_reference' => $data['external_reference'] ?? null,
                'captured_at' => $data['paid_at'],
            ]);

            $order = $payment->order;
            $order->update(['status' => 'paid']);
            $order->logState('paid', null, 'Webhook: payment.captured - ' . ($data['external_reference'] ?? $data['transaction_reference']));

            PaymentLedgerEntry::create([
                'order_id' => $order->id,
                'payment_id' => $payment->id,
                'entry_type' => 'debit_charge',
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'description' => 'Payment captured via webhook (' . ($data['external_reference'] ?? $data['transaction_reference']) . ')',
                'created_at' => now(),
            ]);

            InventoryReservation::whereIn('product_id', $order->items->pluck('product_id'))
                ->where('user_id', $order->user_id)
                ->where('status', 'active')
                ->update(['status' => 'converted']);
        });
    }
}
