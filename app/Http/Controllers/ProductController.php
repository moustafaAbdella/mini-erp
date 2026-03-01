<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\AdjustStockRequest;
use App\Http\Requests\ProductsReuest;
use App\Services\ProductService;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 15);

        $products = Product::withCount('stockMovements')
            ->orderByDesc('id')
            ->paginate($perPage);

        return response()->json($products, 200);
    }

    public function store(ProductsReuest $request, ProductService $productService)
    {
        $product = $productService->createProduct($request);

        return response()->json([
            'message' => 'Product created successfully.',
            'data' => $product,
        ], 201);
    }

    public function adjustStock(AdjustStockRequest $request, Product $product, ProductService $productService)
    {
        $product = $productService->adjustStock($request, $product);

        return response()->json([
            'message' => 'Stock updated successfully.',
            'data' => $product,
        ], 200);
    }

    public function movements(Product $product, Request $request)
    {
        $perPage = (int) $request->get('per_page', 15);

        $movements = $product->stockMovements()
            ->orderByDesc('created_at')
            ->paginate($perPage);

        return response()->json([
            'product' => $product,
            'movements' => $movements,
        ], 200);
    }
}






        