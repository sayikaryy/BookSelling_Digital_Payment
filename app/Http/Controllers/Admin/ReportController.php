<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        $thisWeekStart = Carbon::now()->startOfWeek();
        $thisMonthStart = Carbon::now()->startOfMonth();
        $thisYearStart = Carbon::now()->startOfYear();

        // Revenue Breakdown
        $dailySales = Payment::whereIn('status', ['successful', 'captured'])
            ->whereDate('created_at', $today)
            ->sum('amount');

        $weeklySales = Payment::whereIn('status', ['successful', 'captured'])
            ->where('created_at', '>=', $thisWeekStart)
            ->sum('amount');

        $monthlySales = Payment::whereIn('status', ['successful', 'captured'])
            ->where('created_at', '>=', $thisMonthStart)
            ->sum('amount');

        $yearlySales = Payment::whereIn('status', ['successful', 'captured'])
            ->where('created_at', '>=', $thisYearStart)
            ->sum('amount');

        $totalRevenue = Payment::whereIn('status', ['successful', 'captured'])->sum('amount');
        $totalOrders = Order::count();

        // Best-selling Books
        $topBooks = OrderItem::select('product_id', 'product_name_snapshot', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(total_price) as total_revenue'))
            ->groupBy('product_id', 'product_name_snapshot')
            ->orderByDesc('total_qty')
            ->take(8)
            ->get();

        // Payment Method Statistics
        $paymentMethodStats = Payment::select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(CASE WHEN status IN ("successful", "captured") THEN amount ELSE 0 END) as successful_volume'))
            ->groupBy('payment_method')
            ->get();

        // Payment Status Breakdown
        $successfulPaymentsCount = Payment::whereIn('status', ['successful', 'captured'])->count();
        $pendingPaymentsCount = Payment::whereIn('status', ['pending', 'initiated', 'qr_rendered'])->count();
        $failedPaymentsCount = Payment::whereIn('status', ['failed', 'expired'])->count();

        // Revenue Trend (Last 30 Days)
        $thirtyDayLabels = collect();
        $thirtyDayValues = collect();
        for ($i = 29; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $thirtyDayLabels->push($d->format('M d'));
            $val = Payment::whereIn('status', ['successful', 'captured'])
                ->whereDate('created_at', $d)
                ->sum('amount');
            $thirtyDayValues->push(round($val, 2));
        }

        return view('admin.reports.index', compact(
            'dailySales',
            'weeklySales',
            'monthlySales',
            'yearlySales',
            'totalRevenue',
            'totalOrders',
            'topBooks',
            'paymentMethodStats',
            'successfulPaymentsCount',
            'pendingPaymentsCount',
            'failedPaymentsCount',
            'thirtyDayLabels',
            'thirtyDayValues'
        ));
    }
}
