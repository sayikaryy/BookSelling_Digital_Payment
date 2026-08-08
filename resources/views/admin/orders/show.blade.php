@extends('layouts.admin')

@section('title', 'Order Details — ' . $order->order_number)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('admin.orders.index') }}" class="hover:text-blue-600">Orders</a>
                <span>&rarr;</span>
                <span>{{ $order->order_number }}</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Order #{{ $order->order_number }}</h1>
            <p class="text-xs text-slate-500 mt-1">Placed on {{ $order->created_at ? $order->created_at->format('M d, Y \a\t H:i A') : 'N/A' }}</p>
        </div>

        <div class="flex items-center gap-3">
            <!-- Update Status Dropdown -->
            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex items-center gap-2">
                @csrf
                @method('PATCH')
                <select name="status" onchange="this.form.submit()" class="text-xs font-bold px-3 py-2 rounded-xl border border-slate-200 bg-white shadow-sm focus:ring-2 focus:ring-blue-500 cursor-pointer">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Status: Pending</option>
                    <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Status: Confirmed</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Status: Processing</option>
                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Status: Shipped</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Status: Completed</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Status: Cancelled</option>
                </select>
            </form>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                &larr; Back
            </a>
        </div>
    </div>

    <!-- Order Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Customer Card -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-3">
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-400">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Customer Details
            </div>
            <div>
                <p class="text-sm font-bold text-slate-900">{{ $order->user->name ?? 'Guest Buyer' }}</p>
                <p class="text-xs text-slate-500 mt-0.5">{{ $order->user->email ?? 'No email' }}</p>
                <p class="text-xs text-slate-500 mt-0.5">{{ $order->user->phone_number ?? 'No phone number' }}</p>
            </div>
        </div>

        <!-- Payment Info Card -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-400">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    Payment Details
                </div>
                @if($order->latestPayment)
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $order->latestPayment->status_badge['bg'] }}">
                        {{ $order->latestPayment->status_badge['label'] }}
                    </span>
                @endif
            </div>
            @if($order->latestPayment)
                <div>
                    <p class="text-sm font-bold text-slate-900">{{ $order->latestPayment->method_label }}</p>
                    <p class="text-xs font-mono text-slate-500 mt-0.5">Ref: {{ $order->latestPayment->transaction_reference }}</p>
                    <a href="{{ route('admin.payments.show', $order->latestPayment) }}" class="text-xs font-semibold text-blue-600 hover:underline mt-1 block">Inspect Payment Payload &rarr;</a>
                </div>
            @else
                <p class="text-xs text-slate-400 italic">No payment record associated.</p>
            @endif
        </div>

        <!-- Fulfillment Card -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-400">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    Fulfillment Status
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold {{ $order->status_badge['bg'] }} {{ $order->status_badge['text'] }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $order->status_badge['dot'] }}"></span>
                    {{ $order->status_badge['label'] }}
                </span>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold">Shipping Address:</p>
                <p class="text-xs text-slate-700 mt-0.5">
                    {{ $order->shipping_address_json['address_line'] ?? 'Standard Digital Delivery' }}<br>
                    {{ $order->shipping_address_json['city'] ?? '' }} {{ $order->shipping_address_json['country'] ?? '' }}
                </p>
            </div>
        </div>

    </div>

    <!-- Purchased Books Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 font-bold text-sm text-slate-900">
            Ordered Book Items ({{ $order->items->count() }})
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Book Title</th>
                        <th class="py-3 px-4">SKU</th>
                        <th class="py-3 px-4">Unit Price</th>
                        <th class="py-3 px-4">Quantity</th>
                        <th class="py-3 px-4 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    @if($item->product && $item->product->image_url_full)
                                        <img src="{{ $item->product->image_url_full }}" alt="" class="w-8 h-10 object-cover rounded shadow-sm">
                                    @endif
                                    <div>
                                        <p class="font-bold text-slate-900 text-xs">{{ $item->product_name_snapshot }}</p>
                                        @if($item->product)
                                            <p class="text-[11px] text-slate-400">Author: {{ $item->product->author }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-500">
                                {{ $item->product_sku_snapshot }}
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-900">
                                ${{ number_format($item->unit_price, 2) }}
                            </td>
                            <td class="py-3 px-4 font-bold text-slate-900">
                                {{ $item->quantity }}
                            </td>
                            <td class="py-3 px-4 text-right font-extrabold text-slate-900 text-sm">
                                ${{ number_format($item->total_price, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 font-bold text-slate-800 border-t border-slate-200">
                    <tr>
                        <td colspan="4" class="py-2.5 px-4 text-right text-xs uppercase tracking-wider text-slate-500">Subtotal:</td>
                        <td class="py-2.5 px-4 text-right">${{ number_format($order->subtotal_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="py-2.5 px-4 text-right text-xs uppercase tracking-wider text-slate-500">Tax (5%):</td>
                        <td class="py-2.5 px-4 text-right">${{ number_format($order->tax_amount, 2) }}</td>
                    </tr>
                    <tr class="text-sm font-extrabold text-slate-900 border-t border-slate-200">
                        <td colspan="4" class="py-3 px-4 text-right uppercase tracking-wider">Total Amount:</td>
                        <td class="py-3 px-4 text-right text-blue-600">${{ number_format($order->total_amount, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

</div>
@endsection
