@extends('layouts.admin')

@section('title', 'Digital Payments Management & KHQR Settlement')

@section('content')
<div class="space-y-6">

    <!-- Header Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gradient-to-r from-emerald-950 via-slate-900 to-slate-900 p-6 rounded-3xl text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="z-10">
            <div class="flex items-center gap-2 text-emerald-400 text-xs font-bold uppercase tracking-wider mb-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                FinTech Simulation Engine
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Digital Payments & Settlement Gateway</h1>
            <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-xl">Monitor ABA KHQR, Visa/Mastercard, and Cash on Delivery transactions with live status badge indicators.</p>
        </div>
        <div class="z-10 bg-white/10 p-3 rounded-2xl border border-white/10 text-right shrink-0">
            <span class="text-[10px] text-slate-300 uppercase tracking-widest block font-semibold">Total Settled Volume</span>
            <span class="text-2xl font-extrabold text-emerald-400">${{ number_format($totalProcessedAmount, 2) }}</span>
        </div>
    </div>

    <!-- Payment Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Total Transactions -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold uppercase tracking-wider">
                <span>Transactions</span>
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ number_format($totalTransactionsCount) }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Success Rate: <span class="font-bold text-emerald-600">{{ $successRate }}%</span></p>
        </div>

        <!-- Successful Payments -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm border-l-4 border-l-emerald-500">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold uppercase tracking-wider">
                <span>Successful (Green)</span>
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500"></div>
            </div>
            <p class="text-2xl font-extrabold text-emerald-600 mt-2">{{ number_format($successfulCount) }}</p>
            <p class="text-[11px] text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded-full inline-block mt-1">Completed settlements</p>
        </div>

        <!-- Pending Payments -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm border-l-4 border-l-amber-500">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold uppercase tracking-wider">
                <span>Pending (Yellow)</span>
                <div class="w-2.5 h-2.5 rounded-full bg-amber-500"></div>
            </div>
            <p class="text-2xl font-extrabold text-amber-600 mt-2">{{ number_format($pendingCount) }}</p>
            <p class="text-[11px] text-amber-700 font-semibold bg-amber-50 px-2 py-0.5 rounded-full inline-block mt-1">Awaiting confirmation</p>
        </div>

        <!-- Failed Payments -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm border-l-4 border-l-rose-500">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold uppercase tracking-wider">
                <span>Failed (Red)</span>
                <div class="w-2.5 h-2.5 rounded-full bg-rose-500"></div>
            </div>
            <p class="text-2xl font-extrabold text-rose-600 mt-2">{{ number_format($failedCount) }}</p>
            <p class="text-[11px] text-rose-700 font-semibold bg-rose-50 px-2 py-0.5 rounded-full inline-block mt-1">Rejected / Expired</p>
        </div>

    </div>

    <!-- Analytics Chart -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Payment Gateway Analytics (Last 14 Days)</h3>
                <p class="text-xs text-slate-500">Comparison between ABA KHQR, Credit Card, and Cash on Delivery volume</p>
            </div>
            <div class="flex items-center gap-3 text-xs font-semibold">
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-rose-500"></span> ABA KHQR</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-indigo-600"></span> Credit Card</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-slate-500"></span> COD</span>
            </div>
        </div>
        <div class="h-60 relative">
            <canvas id="paymentAnalyticsChart"></canvas>
        </div>
    </div>

    <!-- Search & Filter Controls -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.payments.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Search Ref / Order / Customer</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="TRX-..., order #, customer name..." 
                    class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Payment Method</label>
                <select name="payment_method" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                    <option value="">All Methods</option>
                    <option value="aba_khqr" {{ request('payment_method') == 'aba_khqr' ? 'selected' : '' }}>ABA KHQR</option>
                    <option value="credit_card" {{ request('payment_method') == 'credit_card' ? 'selected' : '' }}>Credit Card</option>
                    <option value="cash_on_delivery" {{ request('payment_method') == 'cash_on_delivery' ? 'selected' : '' }}>Cash on Delivery</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Status Badge</label>
                <select name="status" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                    <option value="">All Statuses</option>
                    <option value="successful" {{ request('status') == 'successful' ? 'selected' : '' }}>Green — Successful</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Yellow — Pending</option>
                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Red — Failed</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 px-4 bg-slate-900 text-white text-xs font-semibold rounded-xl hover:bg-slate-800 transition-colors">Filter</button>
                <a href="{{ route('admin.payments.index') }}" class="py-2 px-3 bg-slate-100 text-slate-600 text-xs font-semibold rounded-xl hover:bg-slate-200 transition-colors">Reset</a>
            </div>

        </form>
    </div>

    <!-- Payments Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4">Transaction ID</th>
                        <th class="py-3.5 px-4">Order ID</th>
                        <th class="py-3.5 px-4">Customer</th>
                        <th class="py-3.5 px-4">Payment Method</th>
                        <th class="py-3.5 px-4">Amount</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Created Date</th>
                        <th class="py-3.5 px-4 text-right">Simulation Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($payments as $pmt)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            
                            <!-- Transaction ID -->
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-900">
                                <a href="{{ route('admin.payments.show', $pmt) }}" class="hover:text-blue-600">
                                    {{ $pmt->transaction_reference }}
                                </a>
                            </td>

                            <!-- Order ID -->
                            <td class="py-3.5 px-4 font-mono font-semibold text-blue-600">
                                @if($pmt->order)
                                    <a href="{{ route('admin.orders.show', $pmt->order) }}" class="hover:underline">
                                        {{ $pmt->order->order_number }}
                                    </a>
                                @else
                                    N/A
                                @endif
                            </td>

                            <!-- Customer -->
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                {{ $pmt->order->user->name ?? 'Guest Buyer' }}
                            </td>

                            <!-- Payment Method -->
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $pmt->method_badge['bg'] }}">
                                    {{ $pmt->method_badge['label'] }}
                                </span>
                            </td>

                            <!-- Amount -->
                            <td class="py-3.5 px-4 font-extrabold text-slate-900 text-sm">
                                ${{ number_format($pmt->amount, 2) }}
                            </td>

                            <!-- Status Badge -->
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold border shadow-xs {{ $pmt->status_badge['bg'] }}">
                                    <span class="w-2 h-2 rounded-full {{ $pmt->status_badge['dot'] }}"></span>
                                    {{ $pmt->status_badge['label'] }}
                                </span>
                            </td>

                            <!-- Created Date -->
                            <td class="py-3.5 px-4 text-slate-500 text-[11px]">
                                {{ $pmt->created_at ? $pmt->created_at->format('M d, Y H:i') : 'N/A' }}
                            </td>

                            <!-- Simulation Trigger Actions -->
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <form action="{{ route('admin.payments.simulate', $pmt) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="successful">
                                        <button type="submit" title="Simulate Approval (Green)" class="px-2 py-1 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-lg text-[10px] font-bold transition-all border border-emerald-200">
                                            Pass
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.payments.simulate', $pmt) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="failed">
                                        <button type="submit" title="Simulate Failure (Red)" class="px-2 py-1 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white rounded-lg text-[10px] font-bold transition-all border border-rose-200">
                                            Fail
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.payments.show', $pmt) }}" class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400">No payment records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $payments->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctxAnalytics = document.getElementById('paymentAnalyticsChart').getContext('2d');
        new Chart(ctxAnalytics, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartDates) !!},
                datasets: [
                    {
                        label: 'ABA KHQR ($)',
                        data: {!! json_encode($abaDaily) !!},
                        backgroundColor: '#e11d48',
                        borderRadius: 4
                    },
                    {
                        label: 'Credit Card ($)',
                        data: {!! json_encode($cardDaily) !!},
                        backgroundColor: '#4f46e5',
                        borderRadius: 4
                    },
                    {
                        label: 'COD ($)',
                        data: {!! json_encode($codDaily) !!},
                        backgroundColor: '#64748b',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { stacked: true, grid: { display: false }, ticks: { font: { size: 10 } } },
                    y: { stacked: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 }, callback: v => '$' + v } }
                }
            }
        });
    });
</script>
@endpush
