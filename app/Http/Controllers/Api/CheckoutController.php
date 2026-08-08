<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\InventoryReservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $idempotencyKey = $request->header('X-Idempotency-Key');

        if ($idempotencyKey) {
            $existing = Order::where('user_id', $request->user()->id)
                ->where('idempotency_key', $idempotencyKey)
                ->first();

            if ($existing) {
                return response()->json([
                    'status' => 'success',
                    'order' => [
                        'order_uuid' => $existing->order_uuid,
                        'order_number' => $existing->order_number,
                        'total_amount' => $existing->total_amount,
                        'currency' => $existing->currency,
                        'status' => $existing->status,
                    ],
                ], 200);
            }
        }

        $validated = $request->validate([
            'shipping_address.full_name' => 'required|string|max:255',
            'shipping_address.phone' => 'required|string|max:50',
            'shipping_address.street' => 'required|string|max:255',
            'shipping_address.city' => 'required|string|max:255',
            'shipping_address.country' => 'required|string|max:100',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $order = DB::transaction(function () use ($validated, $idempotencyKey, $request) {
            $productIds = collect($validated['items'])->pluck('product_id')->unique();
            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($validated['items'] as $item) {
                $product = $products->get($item['product_id']);
                if (!$product) {
                    throw new \RuntimeException('Product not found: ' . $item['product_id']);
                }
                if ($product->availableStock < $item['quantity']) {
                    throw new \RuntimeException(
                        "Insufficient stock for '{$product->title}'. " .
                        "Requested: {$item['quantity']}, Available: {$product->availableStock}"
                    );
                }
            }

            $subtotal = '0';
            $taxRate = '0.10';
            $shippingFee = '2.0000';

            foreach ($validated['items'] as $item) {
                $product = $products->get($item['product_id']);
                $lineTotal = bcmul((string) $product->price_amount, (string) $item['quantity'], 4);
                $subtotal = bcadd($subtotal, $lineTotal, 4);
            }

            $taxAmount = bcmul($subtotal, $taxRate, 4);
            $totalAmount = bcadd(bcadd($subtotal, $taxAmount, 4), $shippingFee, 4);

            $order = Order::create([
                'order_uuid' => (string) Str::uuid(),
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . rand(1000, 9999),
                'user_id' => $request->user()->id,
                'currency' => $products->first()->currency,
                'subtotal_amount' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => '0.0000',
                'total_amount' => $totalAmount,
                'status' => 'pending_payment',
                'shipping_address_json' => $validated['shipping_address'],
                'idempotency_key' => $idempotencyKey,
            ]);

            $reservationToken = (string) Str::uuid();

            foreach ($validated['items'] as $item) {
                $product = $products->get($item['product_id']);
                $qty = $item['quantity'];
                $lineTotal = bcmul((string) $product->price_amount, (string) $qty, 4);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_sku_snapshot' => $product->sku,
                    'product_name_snapshot' => $product->title,
                    'unit_price' => $product->price_amount,
                    'quantity' => $qty,
                    'total_price' => $lineTotal,
                    'created_at' => now(),
                ]);

                $product->increment('stock_reserved', $qty);

                InventoryReservation::create([
                    'reservation_token' => $reservationToken,
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'quantity' => $qty,
                    'status' => 'active',
                    'expires_at' => now()->addMinutes(30),
                ]);
            }

            $order->logState('pending_payment', $request->user()->id, 'Checkout created');

            return $order;
        });

        return response()->json([
            'status' => 'success',
            'order' => [
                'order_uuid' => $order->order_uuid,
                'order_number' => $order->order_number,
                'total_amount' => $order->total_amount,
                'currency' => $order->currency,
                'status' => $order->status,
            ],
        ], 201);
    }
}
