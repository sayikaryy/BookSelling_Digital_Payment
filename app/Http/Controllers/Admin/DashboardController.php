<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $lowStockThreshold = (int) Setting::get('low_stock_threshold', 10);

        // Core Metrics
        $totalSales = Payment::whereIn('status', ['successful', 'captured'])->sum('amount');
        $totalOrders = Order::count();
        $totalBooks = Product::count();
        $lowStockBooks = Product::where('stock_physical', '>', 0)
            ->where('stock_physical', '<=', $lowStockThreshold)
            ->count();
        $totalCustomers = User::where('role', 'customer')->count();

        // Payment Metrics
        $successfulPayments = Payment::whereIn('status', ['successful', 'captured'])->count();
        $pendingPayments = Payment::whereIn('status', ['pending', 'initiated', 'qr_rendered'])->count();
        $failedPayments = Payment::whereIn('status', ['failed', 'expired'])->count();

        // Revenue Periods
        $todayRevenue = Payment::whereIn('status', ['successful', 'captured'])
            ->whereDate('created_at', Carbon::today())
            ->sum('amount');

        $monthlyRevenue = Payment::whereIn('status', ['successful', 'captured'])
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('amount');

        // Recent Activity
        $recentOrders = Order::with(['user', 'items', 'latestPayment'])
            ->latest('created_at')
            ->take(6)
            ->get();

        $recentPayments = Payment::with('order.user')
            ->latest('created_at')
            ->take(6)
            ->get();

        $lowStockList = Product::where('stock_physical', '<=', $lowStockThreshold)
            ->orderBy('stock_physical', 'asc')
            ->take(5)
            ->get();

        // Chart Data: Last 7 Days Revenue
        $days = collect();
        $dailySalesData = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $days->push($date->format('M d'));
            $sum = Payment::whereIn('status', ['successful', 'captured'])
                ->whereDate('created_at', $date)
                ->sum('amount');
            $dailySalesData->push(round($sum, 2));
        }

        // Chart Data: Payment Methods Breakdown
        $paymentMethodsData = Payment::select('payment_method', DB::raw('count(*) as count'), DB::raw('sum(amount) as total'))
            ->groupBy('payment_method')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->payment_method => [
                    'count' => $item->count,
                    'total' => round($item->total, 2),
                ]];
            });

        return view('admin.dashboard', compact(
            'totalSales',
            'totalOrders',
            'totalBooks',
            'lowStockBooks',
            'totalCustomers',
            'successfulPayments',
            'pendingPayments',
            'failedPayments',
            'todayRevenue',
            'monthlyRevenue',
            'recentOrders',
            'recentPayments',
            'lowStockList',
            'days',
            'dailySalesData',
            'paymentMethodsData'
        ));
    }
}
