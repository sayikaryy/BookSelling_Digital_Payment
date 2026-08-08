@extends('layouts.admin')

@section('title', 'Reports & Financial Analytics')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Sales & FinTech Analytics</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Detailed breakdown of revenue periods, payment gateway metrics, and top-performing book titles.</p>
        </div>
    </div>

    <!-- 6 Period Revenue Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        
        <!-- Daily Sales -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Today's Revenue</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">${{ number_format($dailySales, 2) }}</p>
            <span class="text-[11px] text-sky-600 font-semibold bg-sky-50 px-2 py-0.5 rounded-full inline-block mt-2">Daily total</span>
        </div>

        <!-- Weekly Sales -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">This Week's Revenue</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">${{ number_format($weeklySales, 2) }}</p>
            <span class="text-[11px] text-blue-600 font-semibold bg-blue-50 px-2 py-0.5 rounded-full inline-block mt-2">Current week</span>
        </div>

        <!-- Monthly Sales -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">This Month's Revenue</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">${{ number_format($monthlySales, 2) }}</p>
            <span class="text-[11px] text-indigo-600 font-semibold bg-indigo-50 px-2 py-0.5 rounded-full inline-block mt-2">Current month</span>
        </div>

        <!-- Yearly Sales -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">This Year's Revenue</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">${{ number_format($yearlySales, 2) }}</p>
            <span class="text-[11px] text-purple-600 font-semibold bg-purple-50 px-2 py-0.5 rounded-full inline-block mt-2">Current year</span>
        </div>

        <!-- Cumulative Total Revenue -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Total Revenue</span>
            <p class="text-2xl font-extrabold text-emerald-600 mt-2">${{ number_format($totalRevenue, 2) }}</p>
            <span class="text-[11px] text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded-full inline-block mt-2">All time sum</span>
        </div>

        <!-- Total Orders -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Total Volume</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ number_format($totalOrders) }} Orders</p>
            <span class="text-[11px] text-slate-600 font-semibold bg-slate-100 px-2 py-0.5 rounded-full inline-block mt-2">Completed transactions</span>
        </div>

    </div>

    <!-- 30-Day Revenue Trend Line Graph -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">30-Day Revenue Performance</h3>
                <p class="text-xs text-slate-500">Daily gross revenue captured from digital payment gateways</p>
            </div>
        </div>
        <div class="h-64 relative">
            <canvas id="monthlyTrendChart"></canvas>
        </div>
    </div>

    <!-- Best-Selling Books & Payment Status Comparison -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Top Best Selling Books Table -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
            <h3 class="text-base font-bold text-slate-900">Best-Selling Book Titles</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Book Title</th>
                            <th class="py-3 px-4">Copies Sold</th>
                            <th class="py-3 px-4 text-right">Total Revenue Generated</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        @forelse($topBooks as $b)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-3 px-4 font-bold text-slate-900">
                                    {{ $b->product_name_snapshot }}
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 bg-blue-50 text-blue-700 rounded-lg font-bold">
                                        {{ number_format($b->total_qty) }} copies
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right font-extrabold text-slate-900">
                                    ${{ number_format($b->total_revenue, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-slate-400">No sales data recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Successful vs Failed Payments Card & Donut Chart -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900 mb-1">Payment Status Ratio</h3>
                <p class="text-xs text-slate-500 mb-4">Successful vs Pending vs Failed transactions</p>
                <div class="h-48 relative flex items-center justify-center">
                    <canvas id="statusPieChart"></canvas>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 grid grid-cols-3 text-center text-xs">
                <div>
                    <span class="text-[10px] text-slate-400 block font-semibold uppercase">Successful</span>
                    <span class="font-bold text-emerald-600">{{ $successfulPaymentsCount }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 block font-semibold uppercase">Pending</span>
                    <span class="font-bold text-amber-600">{{ $pendingPaymentsCount }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 block font-semibold uppercase">Failed</span>
                    <span class="font-bold text-rose-600">{{ $failedPaymentsCount }}</span>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 30 Day Revenue Line Chart
        const ctxTrend = document.getElementById('monthlyTrendChart').getContext('2d');
        const fillGrad = ctxTrend.createLinearGradient(0, 0, 0, 250);
        fillGrad.addColorStop(0, 'rgba(79, 70, 229, 0.3)');
        fillGrad.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: {!! json_encode($thirtyDayLabels) !!},
                datasets: [{
                    label: 'Revenue ($)',
                    data: {!! json_encode($thirtyDayValues) !!},
                    borderColor: '#4f46e5',
                    borderWidth: 3,
                    backgroundColor: fillGrad,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#4f46e5',
                    pointRadius: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 10 } } },
                    y: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 }, callback: v => '$' + v } }
                }
            }
        });

        // Status Doughnut Chart
        const ctxPie = document.getElementById('statusPieChart').getContext('2d');
        new Chart(ctxPie, {
            type: 'pie',
            data: {
                labels: ['Successful', 'Pending', 'Failed'],
                datasets: [{
                    data: [{{ $successfulPaymentsCount }}, {{ $pendingPaymentsCount }}, {{ $failedPaymentsCount }}],
                    backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } }
            }
        });
    });
</script>
@endpush
