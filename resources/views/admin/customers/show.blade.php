@extends('layouts.admin')

@section('title', 'Customer Profile — ' . $customer->name)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('admin.customers.index') }}" class="hover:text-blue-600">Customers</a>
                <span>&rarr;</span>
                <span>{{ $customer->name }}</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $customer->name }}</h1>
        </div>

        <div class="flex items-center gap-3">
            <form action="{{ route('admin.customers.toggle-status', $customer) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="px-4 py-2 text-xs font-bold rounded-xl border shadow-sm transition-all {{ $customer->is_active ? 'bg-rose-50 text-rose-700 border-rose-200 hover:bg-rose-600 hover:text-white' : 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-600 hover:text-white' }}">
                    {{ $customer->is_active ? 'Deactivate Account' : 'Activate Account' }}
                </button>
            </form>
            <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                &larr; Back
            </a>
        </div>
    </div>

    <!-- Customer Overview Header Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div>
            <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Email Address</span>
            <span class="text-sm font-bold text-slate-900 mt-0.5 block">{{ $customer->email }}</span>
        </div>
        <div>
            <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Phone Number</span>
            <span class="text-sm font-bold text-slate-900 mt-0.5 block">{{ $customer->phone_number ?? 'N/A' }}</span>
        </div>
        <div>
            <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Lifetime Spent</span>
            <span class="text-xl font-extrabold text-emerald-600 mt-0.5 block">${{ number_format($totalSpent, 2) }}</span>
        </div>
    </div>

    <!-- Order History Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 font-bold text-sm text-slate-900 flex items-center justify-between">
            <span>Customer Purchase History ({{ $customer->orders->count() }})</span>
            <span class="text-xs text-slate-400 font-normal">All historical orders</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Order Number</th>
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4">Items Count</th>
                        <th class="py-3 px-4">Total Amount</th>
                        <th class="py-3 px-4">Payment Method</th>
                        <th class="py-3 px-4">Order Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($customer->orders as $ord)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-slate-900">
                                {{ $ord->order_number }}
                            </td>
                            <td class="py-3 px-4 text-slate-500 text-[11px]">
                                {{ $ord->created_at ? $ord->created_at->format('M d, Y H:i') : 'N/A' }}
                            </td>
                            <td class="py-3 px-4">
                                {{ $ord->items->sum('quantity') }} items
                            </td>
                            <td class="py-3 px-4 font-extrabold text-slate-900">
                                ${{ number_format($ord->total_amount, 2) }}
                            </td>
                            <td class="py-3 px-4">
                                @if($ord->latestPayment)
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $ord->latestPayment->method_badge['bg'] }}">
                                        {{ $ord->latestPayment->method_badge['label'] }}
                                    </span>
                                @else
                                    <span class="text-slate-400">N/A</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $ord->status_badge['bg'] }} {{ $ord->status_badge['text'] }}">
                                    {{ $ord->status_badge['label'] }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('admin.orders.show', $ord) }}" class="text-xs font-semibold text-blue-600 hover:underline">View Order &rarr;</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">This customer has placed no orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
