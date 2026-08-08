@extends('layouts.admin')

@section('title', 'Add New Book')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Add New Book Title</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Enter complete book details, assign categories, pricing, stock quantity, and cover image.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
            &larr; Back to Books
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Title -->
                <div class="md:col-span-2">
                    <label for="title" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Book Title *</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required placeholder="e.g. Clean Code: Handbook of Agile Software Craftsmanship"
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white @error('title') border-rose-500 @enderror">
                    @error('title')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Author -->
                <div>
                    <label for="author" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Author Name</label>
                    <input type="text" name="author" id="author" value="{{ old('author') }}" placeholder="e.g. Robert C. Martin"
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                </div>

                <!-- Category -->
                <div>
                    <label for="category_id" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Category</label>
                    <select name="category_id" id="category_id" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                        <option value="">Select Category...</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- SKU -->
                <div>
                    <label for="sku" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">SKU Code *</label>
                    <input type="text" name="sku" id="sku" value="{{ old('sku', 'BOOK-' . rand(1000, 9999)) }}" required placeholder="BOOK-001"
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white font-mono">
                    @error('sku')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- ISBN -->
                <div>
                    <label for="isbn" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">ISBN Number</label>
                    <input type="text" name="isbn" id="isbn" value="{{ old('isbn') }}" placeholder="978-0132350884"
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white font-mono">
                </div>

                <!-- Price -->
                <div>
                    <label for="price_amount" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Price Amount ($ USD) *</label>
                    <input type="number" step="0.01" min="0" name="price_amount" id="price_amount" value="{{ old('price_amount') }}" required placeholder="29.99"
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white font-bold">
                    @error('price_amount')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    <input type="hidden" name="currency" value="USD">
                </div>

                <!-- Physical Stock Quantity -->
                <div>
                    <label for="stock_physical" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Physical Stock Quantity *</label>
                    <input type="number" min="0" name="stock_physical" id="stock_physical" value="{{ old('stock_physical', 20) }}" required placeholder="20"
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white font-bold">
                    @error('stock_physical')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Format -->
                <div>
                    <label for="format" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Book Format</label>
                    <input type="text" name="format" id="format" value="{{ old('format', 'Paperback') }}" placeholder="Hardcover / Paperback / eBook"
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                </div>

                <!-- Download Link (Optional for eBook) -->
                <div>
                    <label for="download_link" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Digital Asset / Download URL (Optional)</label>
                    <input type="url" name="download_link" id="download_link" value="{{ old('download_link') }}" placeholder="https://example.com/ebook.pdf"
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                </div>

                <!-- Image Upload or External Image URL -->
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <div>
                        <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-1">Upload Cover File</label>
                        <input type="file" name="image" accept="image/*" class="text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-500 cursor-pointer">
                    </div>
                    <div>
                        <label for="image_url_input" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-1">Or Direct Image Cover URL</label>
                        <input type="url" name="image_url_input" id="image_url_input" value="{{ old('image_url_input') }}" placeholder="https://images.unsplash.com/photo-..."
                            class="w-full px-3 py-2 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="description" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Book Description & Synopsis</label>
                    <textarea name="description" id="description" rows="4" placeholder="Brief summary of book contents, key takeaways, chapter outlines..."
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">{{ old('description') }}</textarea>
                </div>

                <!-- Active Status Toggle -->
                <div class="md:col-span-2 flex items-center gap-3">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                        class="w-5 h-5 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                    <label for="is_active" class="text-sm font-semibold text-slate-800">Publish immediately to catalog</label>
                </div>

            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold shadow-lg shadow-blue-600/30 transition-all">
                    Save Book to Inventory
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
