@extends('layouts.admin')

@section('title', 'Book Details — ' . $product->title)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-slate-500 text-xs font-semibold mb-1">
                <a href="{{ route('admin.products.index') }}" class="hover:text-blue-600">Books</a>
                <span>&rarr;</span>
                <span>{{ $product->category->name ?? 'Uncategorized' }}</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $product->title }}</h1>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('admin.products.edit', $product) }}" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold shadow-md shadow-blue-600/20 transition-all">
                Edit Book
            </a>
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                Back
            </a>
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Book Cover Column -->
        <div class="flex flex-col items-center text-center">
            <div class="w-48 h-64 rounded-2xl shadow-xl overflow-hidden border border-slate-200 relative bg-slate-100 mb-4 group">
                <img src="{{ $product->image_url_full ?? 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=400' }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $product->stock_status === 'out_of_stock' ? 'bg-rose-100 text-rose-800 border-rose-200' : ($product->stock_status === 'low_stock' ? 'bg-amber-100 text-amber-800 border-amber-200' : 'bg-emerald-100 text-emerald-800 border-emerald-200') }}">
                {{ ucfirst(str_replace('_', ' ', $product->stock_status)) }} ({{ $product->stock_physical }} left)
            </span>
        </div>

        <!-- Book Meta Column -->
        <div class="md:col-span-2 space-y-6">
            <div class="grid grid-cols-2 gap-4 pb-6 border-b border-slate-100">
                <div>
                    <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Price</span>
                    <span class="text-2xl font-extrabold text-slate-900">${{ number_format($product->price_amount, 2) }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Author</span>
                    <span class="text-base font-bold text-slate-800">{{ $product->author ?? 'N/A' }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Category</span>
                    <span class="text-sm font-semibold text-blue-600 bg-blue-50 px-2.5 py-0.5 rounded-lg inline-block mt-0.5">{{ $product->category->name ?? 'Uncategorized' }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Format</span>
                    <span class="text-sm font-semibold text-slate-800">{{ $product->format ?? 'Standard' }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">SKU</span>
                    <span class="text-sm font-mono font-bold text-slate-700">{{ $product->sku }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">ISBN</span>
                    <span class="text-sm font-mono font-bold text-slate-700">{{ $product->isbn ?? 'N/A' }}</span>
                </div>
            </div>

            <div>
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Description & Synopsis</h3>
                <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line bg-slate-50 p-4 rounded-xl border border-slate-100">
                    {{ $product->description ?? 'No description provided for this book.' }}
                </p>
            </div>

            @if($product->download_link)
                <div class="pt-2">
                    <span class="text-xs font-bold text-slate-800 uppercase tracking-wider block mb-1">Digital Asset URL</span>
                    <a href="{{ $product->download_link }}" target="_blank" class="text-xs font-mono text-blue-600 underline hover:text-blue-800 break-all">
                        {{ $product->download_link }}
                    </a>
                </div>
            @endif
        </div>

    </div>

</div>
@endsection
