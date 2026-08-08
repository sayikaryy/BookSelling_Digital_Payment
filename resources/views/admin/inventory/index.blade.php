@extends('layouts.admin')

@section('title', 'Inventory & Stock Control')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Inventory & Stock Audit</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Real-time stock valuation, reorder thresholds, and bulk inventory adjustments.</p>
        </div>
    </div>

    <!-- Inventory 4 Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Total Physical Stock -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold uppercase tracking-wider">
                <span>Total Units</span>
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ number_format($totalPhysicalStock) }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Physical book items</p>
        </div>

        <!-- Low Stock -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm border-l-4 border-l-amber-500">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold uppercase tracking-wider">
                <span>Low Stock (&le; {{ $threshold }})</span>
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
            </div>
            <p class="text-2xl font-extrabold text-amber-600 mt-2">{{ number_format($lowStockCount) }}</p>
            <p class="text-[11px] text-amber-700 font-semibold bg-amber-50 px-2 py-0.5 rounded-full inline-block mt-1">Needs reordering</p>
        </div>

        <!-- Out of Stock -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm border-l-4 border-l-rose-500">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold uppercase tracking-wider">
                <span>Out of Stock (0)</span>
                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
            </div>
            <p class="text-2xl font-extrabold text-rose-600 mt-2">{{ number_format($outOfStockCount) }}</p>
            <p class="text-[11px] text-rose-700 font-semibold bg-rose-50 px-2 py-0.5 rounded-full inline-block mt-1">Unfulfillable titles</p>
        </div>

        <!-- Stock Valuation -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold uppercase tracking-wider">
                <span>Total Asset Value</span>
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-2xl font-extrabold text-emerald-600 mt-2">${{ number_format($totalStockValue, 2) }}</p>
            <p class="text-[11px] text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded-full inline-block mt-1">Retail value</p>
        </div>

    </div>

    <!-- Recently Updated Stock Section -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <h3 class="text-sm font-bold text-slate-900 mb-3 flex items-center gap-2">
            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Recently Updated Book Stock
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 text-xs">
            @foreach($recentlyUpdated as $b)
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center gap-3">
                    <img src="{{ $b->image_url_full ?? 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=100' }}" class="w-8 h-11 object-cover rounded shrink-0">
                    <div class="min-w-0">
                        <p class="font-bold text-slate-900 truncate">{{ $b->title }}</p>
                        <p class="text-[11px] font-extrabold text-blue-600 mt-0.5">{{ $b->stock_physical }} units</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Inventory Bulk Update Table -->
    <form action="{{ route('admin.inventory.bulk-update') }}" method="POST" class="space-y-4">
        @csrf

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <h3 class="font-bold text-sm text-slate-900">Inventory Stock Table</h3>
                    <span class="text-xs text-slate-400 font-normal">Edit stock quantities directly below</span>
                </div>
                <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold shadow-md shadow-blue-600/20 transition-all self-start sm:self-auto">
                    Save Bulk Stock Updates
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Book Title</th>
                            <th class="py-3 px-4">SKU</th>
                            <th class="py-3 px-4">Category</th>
                            <th class="py-3 px-4">Unit Price</th>
                            <th class="py-3 px-4">Current Physical Stock</th>
                            <th class="py-3 px-4">Status Indicator</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        @forelse($products as $book)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3 px-4 font-bold text-slate-900">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $book->image_url_full ?? 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=100' }}" class="w-8 h-10 object-cover rounded shrink-0">
                                        <span>{{ $book->title }}</span>
                                    </div>
                                </td>
                                <td class="py-3 px-4 font-mono text-slate-500">
                                    {{ $book->sku }}
                                </td>
                                <td class="py-3 px-4">
                                    {{ $book->category->name ?? 'Uncategorized' }}
                                </td>
                                <td class="py-3 px-4 font-extrabold text-slate-900">
                                    ${{ number_format($book->price_amount, 2) }}
                                </td>
                                <td class="py-3 px-4">
                                    <input type="number" name="stock[{{ $book->id }}]" value="{{ $book->stock_physical }}" min="0" 
                                        class="w-20 px-3 py-1 text-xs border border-slate-300 rounded-lg text-center font-bold focus:ring-2 focus:ring-blue-500 focus:outline-none bg-slate-50">
                                </td>
                                <td class="py-3 px-4">
                                    @if($book->stock_physical == 0)
                                        <span class="inline-flex items-center gap-1 bg-rose-100 text-rose-800 border border-rose-200 px-2.5 py-0.5 rounded-full font-bold text-[10px]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Out of Stock
                                        </span>
                                    @elseif($book->stock_physical <= $threshold)
                                        <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-800 border border-amber-200 px-2.5 py-0.5 rounded-full font-bold text-[10px]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Low Stock
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-800 border border-emerald-200 px-2.5 py-0.5 rounded-full font-bold text-[10px]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Normal
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">No books found in inventory.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($products->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </form>

</div>
@endsection
