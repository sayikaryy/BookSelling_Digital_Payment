<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->orderBy('id', 'desc');

        // Search title, author, SKU, ISBN
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', $categoryId);
        }

        // Stock status filter
        $lowStockThreshold = (int) Setting::get('low_stock_threshold', 10);
        if ($stockStatus = $request->query('stock_status')) {
            if ($stockStatus === 'in_stock') {
                $query->where('stock_physical', '>', $lowStockThreshold);
            } elseif ($stockStatus === 'low_stock') {
                $query->where('stock_physical', '>', 0)->where('stock_physical', '<=', $lowStockThreshold);
            } elseif ($stockStatus === 'out_of_stock') {
                $query->where('stock_physical', '<=', 0);
            }
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'sku' => 'required|string|max:100|unique:products',
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:50',
            'format' => 'nullable|string|max:50',
            'download_link' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            'image_url_input' => 'nullable|url|max:500',
            'price_amount' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'stock_physical' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);
        $validated['stock_reserved'] = 0;
        $validated['version'] = 1;
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $validated['image_url'] = $request->file('image')->store('products', 'public');
        } elseif (!empty($request->image_url_input)) {
            $validated['image_url'] = $request->image_url_input;
        }

        unset($validated['image'], $validated['image_url_input']);

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Book added successfully to inventory.');
    }

    public function show(Product $product)
    {
        $product->load('category');
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'sku' => 'required|string|max:100|unique:products,sku,' . $product->id,
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:50',
            'format' => 'nullable|string|max:50',
            'download_link' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            'image_url_input' => 'nullable|url|max:500',
            'price_amount' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'stock_physical' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($product->image_url && !str_starts_with($product->image_url, 'http')) {
                Storage::disk('public')->delete($product->image_url);
            }
            $validated['image_url'] = $request->file('image')->store('products', 'public');
        } elseif (!empty($request->image_url_input)) {
            $validated['image_url'] = $request->image_url_input;
        }

        unset($validated['image'], $validated['image_url_input']);

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Book information updated successfully.');
    }

    public function quickStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'stock_physical' => 'required|integer|min:0',
        ]);

        $product->update(['stock_physical' => $validated['stock_physical']]);

        return back()->with('success', "Stock for \"{$product->title}\" updated to {$product->stock_physical}.");
    }

    public function destroy(Product $product)
    {
        if ($product->image_url && !str_starts_with($product->image_url, 'http')) {
            Storage::disk('public')->delete($product->image_url);
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Book deleted successfully.');
    }
}
