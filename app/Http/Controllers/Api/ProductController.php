<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::where('is_active', true);

        if ($request->filled('category')) {
            $query->where(function ($q) use ($request) {
                $q->where('description', 'like', '%'.$request->category.'%')
                    ->orWhere('sku', 'like', $request->category.'%');
            });
        }

        $products = $query->paginate($request->integer('per_page', 12));

        return response()->json([
            'status' => 'success',
            'data' => $products->map(fn(Product $p) => [
                'id' => $p->id,
                'sku' => $p->sku,
                'title' => $p->title,
                'slug' => $p->slug,
                'price_amount' => $p->price_amount,
                'currency' => $p->currency,
                'stock_physical' => $p->stock_physical,
                'stock_reserved' => $p->stock_reserved,
                'image_url' => $p->image_url_full,
            ]),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'total' => $products->total(),
            ],
        ]);
    }
}
