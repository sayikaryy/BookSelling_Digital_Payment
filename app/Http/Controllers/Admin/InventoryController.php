<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $threshold = (int) Setting::get('low_stock_threshold', 10);

        // Core Statistics
        $totalPhysicalStock = Product::sum('stock_physical');
        $lowStockCount = Product::where('stock_physical', '>', 0)->where('stock_physical', '<=', $threshold)->count();
        $outOfStockCount = Product::where('stock_physical', '<=', 0)->count();
        $totalStockValue = Product::selectRaw('SUM(price_amount * stock_physical) as total_val')->value('total_val') ?? 0;

        $recentlyUpdated = Product::with('category')
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        $query = Product::with('category')->orderBy('stock_physical', 'asc');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        if ($filter = $request->query('filter')) {
            if ($filter === 'low_stock') {
                $query->where('stock_physical', '>', 0)->where('stock_physical', '<=', $threshold);
            } elseif ($filter === 'out_of_stock') {
                $query->where('stock_physical', '<=', 0);
            } elseif ($filter === 'in_stock') {
                $query->where('stock_physical', '>', $threshold);
            }
        }

        $products = $query->paginate(20)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.inventory.index', compact(
            'products',
            'totalPhysicalStock',
            'lowStockCount',
            'outOfStockCount',
            'totalStockValue',
            'recentlyUpdated',
            'threshold',
            'categories'
        ));
    }

    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'stock' => 'required|array',
            'stock.*' => 'required|integer|min:0',
        ]);

        foreach ($validated['stock'] as $productId => $newStock) {
            Product::where('id', $productId)->update(['stock_physical' => $newStock]);
        }

        return back()->with('success', 'Bulk stock quantities updated successfully.');
    }
}
