@extends('layouts.admin')

@section('title', 'Order Management')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Order Management</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Track customer book purchases, payment settlement statuses, and fulfillment stages.</p>
        </div>
    </div>

    <!-- Status Tabs & Filter Controls -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
        
        <!-- Quick Status Filter Pills -->
        <div class="flex items-center gap-1.5 overflow-x-auto custom-scrollbar pb-1">
            <a href="{{ route('admin.orders.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all shrink-0 {{ !request('status') ? 'bg-slate-900 text-white shadow-md' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                All Orders ({{ array_sum($statusCounts->toArray()) }})
            </a>
            @foreach($statuses as $stKey => $stLabel)
                <a href="{{ route('admin.orders.index', ['status' => $stKey]) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all shrink-0 {{ request('status') === $stKey ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $stLabel }} ({{ $statusCounts[$stKey] ?? 0 }})
                </a>
            @endforeach
        </div>

        <!-- Search Form -->
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex gap-3">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <div class="relative flex-1">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Order # (e.g. ORD-20260809-1001) or customer name/email..." 
                    class="w-full pl-10 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
            </div>
            <button type="submit" class="px-5 py-2 bg-slate-900 text-white text-xs font-semibold rounded-xl hover:bg-slate-800 transition-colors">
                Search Orders
            </button>
        </form>

    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4">Order ID</th>
                        <th class="py-3.5 px-4">Customer</th>
                        <th class="py-3.5 px-4">Date</th>
                        <th class="py-3.5 px-4">Items</th>
                        <th class="py-3.5 px-4">Total Amount</th>
                        <th class="py-3.5 px-4">Payment Method</th>
                        <th class="py-3.5 px-4">Payment Status</th>
                        <th class="py-3.5 px-4">Order Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            
                            <!-- Order ID -->
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-900 text-xs">
                                <a href="{{ route('admin.orders.show', $order) }}" class="hover:text-blue-600">
                                    {{ $order->order_number }}
                                </a>
                            </td>

                            <!-- Customer -->
                            <td class="py-3.5 px-4">
                                <div>
                                    <p class="font-bold text-slate-900 text-xs">{{ $order->user->name ?? 'Guest Buyer' }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $order->user->email ?? 'N/A' }}</p>
                                </div>
                            </td>

                            <!-- Date -->
                            <td class="py-3.5 px-4 text-slate-500 text-[11px]">
                                {{ $order->created_at ? $order->created_at->format('M d, Y H:i') : 'N/A' }}
                            </td>

                            <!-- Items count -->
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 font-semibold text-slate-700 text-[11px]">
                                    {{ $order->items->sum('quantity') }} books ({{ $order->items->count() }} titles)
                                </span>
                            </td>

                            <!-- Total amount -->
                            <td class="py-3.5 px-4 font-extrabold text-slate-900 text-sm">
                                ${{ number_format($order->total_amount, 2) }}
                            </td>

                            <!-- Payment Method -->
                            <td class="py-3.5 px-4">
                                @if($order->latestPayment)
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $order->latestPayment->method_badge['bg'] }}">
                                        {{ $order->latestPayment->method_badge['label'] }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[11px]">Not Specified</span>
                                @endif
                            </td>

                            <!-- Payment Status -->
                            <td class="py-3.5 px-4">
                                @if($order->latestPayment)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $order->latestPayment->status_badge['bg'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $order->latestPayment->status_badge['dot'] }}"></span>
                                        {{ $order->latestPayment->status_badge['label'] }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[11px]">Unpaid</span>
                                @endif
                            </td>

                            <!-- Order Status Dropdown / Badge -->
                            <td class="py-3.5 px-4">
                                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="text-[11px] font-bold px-2 py-1 rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer {{ $order->status_badge['bg'] }} {{ $order->status_badge['text'] }}">
                                        @foreach($statuses as $stKey => $stLabel)
                                            <option value="{{ $stKey }}" {{ $order->status === $stKey ? 'selected' : '' }}>
                                                {{ $stLabel }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white text-[11px] font-bold transition-all inline-flex items-center gap-1">
                                    View Details &rarr;
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-slate-400">No orders found matching the filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
