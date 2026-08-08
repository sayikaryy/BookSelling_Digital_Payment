@extends('layouts.admin')

@section('title', 'Dashboard & Financial Summary')

@section('content')
<div class="space-y-6">

    <!-- Header Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gradient-to-r from-slate-900 via-slate-800 to-blue-950 p-6 rounded-3xl text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="z-10">
            <!-- <div class="flex items-center gap-2 text-sky-400 text-xs font-bold uppercase tracking-wider mb-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                FinTech Executive Overview
            </div> -->
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Bookstore & Digital Payment </h1>
            <!-- <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-xl">Real-time telemetry on book sales, inventory health, ABA KHQR settlements, and payment statuses.</p> -->
        </div>
        <div class="z-10 flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.payments.index') }}" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold backdrop-blur transition-all border border-white/10 flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                Digital Payments
            </a>
            <a href="{{ route('admin.products.create') }}" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold shadow-lg shadow-blue-600/30 transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add New Book
            </a>
        </div>
    </div>

    <!-- 10 Primary Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        
        <!-- Total Sales -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Sales</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">${{ number_format($totalSales, 2) }}</p>
            <span class="text-[11px] text-emerald-600 font-semibold bg-emerald-50 px-2 py-0.5 rounded-full inline-block mt-2">All time revenue</span>
        </div>

        <!-- Total Orders -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Orders</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ number_format($totalOrders) }}</p>
            <span class="text-[11px] text-blue-600 font-semibold bg-blue-50 px-2 py-0.5 rounded-full inline-block mt-2">Orders processed</span>
        </div>

        <!-- Today's Revenue -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Today's Revenue</span>
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">${{ number_format($todayRevenue, 2) }}</p>
            <span class="text-[11px] text-sky-600 font-semibold bg-sky-50 px-2 py-0.5 rounded-full inline-block mt-2">Today's settlements</span>
        </div>

        <!-- Monthly Revenue -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Monthly Revenue</span>
                <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">${{ number_format($monthlyRevenue, 2) }}</p>
            <span class="text-[11px] text-indigo-600 font-semibold bg-indigo-50 px-2 py-0.5 rounded-full inline-block mt-2">This month</span>
        </div>

        <!-- Total Customers -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Customers</span>
                <div class="w-9 h-9 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ number_format($totalCustomers) }}</p>
            <span class="text-[11px] text-violet-600 font-semibold bg-violet-50 px-2 py-0.5 rounded-full inline-block mt-2">Registered buyers</span>
        </div>

        <!-- Total Books -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Books</span>
                <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ number_format($totalBooks) }}</p>
            <span class="text-[11px] text-purple-600 font-semibold bg-purple-50 px-2 py-0.5 rounded-full inline-block mt-2">In catalog</span>
        </div>

        <!-- Low Stock Books -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Low Stock Books</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-amber-600 mt-2">{{ number_format($lowStockBooks) }}</p>
            <span class="text-[11px] text-amber-700 font-semibold bg-amber-50 px-2 py-0.5 rounded-full inline-block mt-2">Needs reorder</span>
        </div>

        <!-- Successful Payments -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Successful Payments</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-emerald-600 mt-2">{{ number_format($successfulPayments) }}</p>
            <span class="text-[11px] text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded-full inline-block mt-2">Green Badge</span>
        </div>

        <!-- Pending Payments -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pending Payments</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-amber-600 mt-2">{{ number_format($pendingPayments) }}</p>
            <span class="text-[11px] text-amber-700 font-semibold bg-amber-50 px-2 py-0.5 rounded-full inline-block mt-2">Yellow Badge</span>
        </div>

        <!-- Failed Payments -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Failed Payments</span>
                <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-rose-600 mt-2">{{ number_format($failedPayments) }}</p>
            <span class="text-[11px] text-rose-700 font-semibold bg-rose-50 px-2 py-0.5 rounded-full inline-block mt-2">Red Badge</span>
        </div>

    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Revenue Trend Line Chart -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">7-Day Sales & Settlement Trend</h3>
                    <p class="text-xs text-slate-500">Daily revenue captured across all payment gateways</p>
                </div>
                <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-lg">USD Currency</span>
            </div>
            <div class="h-64 relative">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Payment Method Distribution Chart -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-base font-bold text-slate-900">Payment Gateways</h3>
                    <span class="text-xs text-slate-500 font-medium">Distribution</span>
                </div>
                <p class="text-xs text-slate-500 mb-4">Volume breakdown by ABA KHQR, Cards, and COD</p>
                <div class="h-52 relative flex items-center justify-center">
                    <canvas id="paymentMethodsChart"></canvas>
                </div>
            </div>
            <div class="pt-4 border-t border-slate-100 grid grid-cols-3 text-center text-xs gap-2">
                <div>
                    <span class="text-[10px] text-slate-400 block uppercase font-semibold">ABA KHQR</span>
                    <span class="font-bold text-rose-600">${{ number_format($paymentMethodsData['aba_khqr']['total'] ?? 0, 2) }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 block uppercase font-semibold">Cards</span>
                    <span class="font-bold text-indigo-600">${{ number_format($paymentMethodsData['credit_card']['total'] ?? 0, 2) }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 block uppercase font-semibold">COD</span>
                    <span class="font-bold text-slate-700">${{ number_format($paymentMethodsData['cash_on_delivery']['total'] ?? 0, 2) }}</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Recent Payments & Low Stock Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Recent Payments Table -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Recent Digital Transactions</h3>
                    <p class="text-xs text-slate-500">Real-time payment logs and gateway status</p>
                </div>
                <a href="{{ route('admin.payments.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">View All Payments &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-100">
                        <tr>
                            <th class="py-3 px-4">Transaction Ref</th>
                            <th class="py-3 px-4">Customer</th>
                            <th class="py-3 px-4">Method</th>
                            <th class="py-3 px-4">Amount</th>
                            <th class="py-3 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        @forelse($recentPayments as $payment)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3 px-4 font-mono font-semibold text-slate-900">
                                    <a href="{{ route('admin.payments.show', $payment) }}" class="hover:text-blue-600">
                                        {{ $payment->transaction_reference }}
                                    </a>
                                </td>
                                <td class="py-3 px-4">
                                    {{ $payment->order->user->name ?? 'Guest' }}
                                </td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $payment->method_badge['bg'] }}">
                                        {{ $payment->method_badge['label'] }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 font-bold text-slate-900">
                                    ${{ number_format($payment->amount, 2) }}
                                </td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $payment->status_badge['bg'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $payment->status_badge['dot'] }}"></span>
                                        {{ $payment->status_badge['label'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-400">No payment logs found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Low Stock Alert Widget -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></div>
                        <h3 class="text-base font-bold text-slate-900">Low Stock Books</h3>
                    </div>
                    <a href="{{ route('admin.inventory.index') }}" class="text-xs font-semibold text-amber-600 hover:text-amber-700">Inventory &rarr;</a>
                </div>
                <p class="text-xs text-slate-500 mb-4">Books requiring immediate physical stock replenishment.</p>

                <div class="space-y-3">
                    @forelse($lowStockList as $book)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100 hover:border-amber-200 transition-all">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ $book->image_url_full ?? 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=100' }}" alt="{{ $book->title }}" class="w-9 h-11 object-cover rounded shadow-sm shrink-0">
                                <div class="truncate">
                                    <p class="text-xs font-bold text-slate-900 truncate">{{ $book->title }}</p>
                                    <p class="text-[11px] text-slate-500">Author: {{ $book->author ?? 'Unknown' }}</p>
                                </div>
                            </div>
                            <div class="text-right shrink-0 ml-2">
                                <span class="px-2 py-1 rounded-lg text-xs font-extrabold {{ $book->stock_physical == 0 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $book->stock_physical }} left
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400 text-xs">
                            <svg class="w-8 h-8 mx-auto mb-2 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            All book stock levels are healthy!
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 text-center">
                <a href="{{ route('admin.products.create') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">+ Add New Stock Item</a>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Revenue Line Chart
        const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
        const revenueGradient = ctxRevenue.createLinearGradient(0, 0, 0, 250);
        revenueGradient.addColorStop(0, 'rgba(2, 132, 199, 0.35)');
        revenueGradient.addColorStop(1, 'rgba(2, 132, 199, 0.0)');

        new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: {!! json_encode($days) !!},
                datasets: [{
                    label: 'Daily Sales ($)',
                    data: {!! json_encode($dailySalesData) !!},
                    borderColor: '#0284c7',
                    borderWidth: 3,
                    backgroundColor: revenueGradient,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#0284c7',
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                    y: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 11 }, callback: v => '$' + v } }
                }
            }
        });

        // Payment Methods Doughnut Chart
        const ctxPayment = document.getElementById('paymentMethodsChart').getContext('2d');
        new Chart(ctxPayment, {
            type: 'doughnut',
            data: {
                labels: ['ABA KHQR', 'Credit Card', 'Cash on Delivery'],
                datasets: [{
                    data: [
                        {{ $paymentMethodsData['aba_khqr']['count'] ?? 0 }},
                        {{ $paymentMethodsData['credit_card']['count'] ?? 0 }},
                        {{ $paymentMethodsData['cash_on_delivery']['count'] ?? 0 }}
                    ],
                    backgroundColor: ['#e11d48', '#4f46e5', '#64748b'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
                },
                cutout: '68%'
            }
        });
    });
</script>
@endpush
