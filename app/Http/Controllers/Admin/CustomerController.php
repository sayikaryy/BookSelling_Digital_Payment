<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'customer')->withCount('orders')->orderBy('id', 'desc');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        if ($request->has('is_active') && $request->query('is_active') !== null) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $customers = $query->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        if ($customer->role !== 'customer') {
            abort(404);
        }

        $customer->load(['orders.latestPayment', 'orders.items.product']);
        $totalSpent = $customer->orders()
            ->whereHas('payments', function ($pq) {
                $pq->whereIn('status', ['successful', 'captured']);
            })
            ->sum('total_amount');

        return view('admin.customers.show', compact('customer', 'totalSpent'));
    }

    public function toggleStatus(User $customer)
    {
        if ($customer->role !== 'customer') {
            abort(403, 'Unauthorized action.');
        }

        $customer->is_active = !$customer->is_active;
        $customer->save();

        $statusText = $customer->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Customer {$customer->name} account has been {$statusText}.");
    }
}
