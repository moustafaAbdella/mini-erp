<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\ProductsReuest;
use App\Http\Requests\AdjustStockRequest;

class ProductService
{
    public function createProduct(ProductsReuest $request): Product
    {
        return DB::transaction(function () use ($request) {
            $product = Product::create($request->validated());

            if ($product->quantity > 0) {
                $product->stockMovements()->create([
                    'type' => 'in',
                    'quantity' => $product->quantity,
                    'notes' => 'Initial stock',
                ]);
            }

            return $product;
        });
    }

    public function adjustStock(AdjustStockRequest $request, Product $product): Product
    {
        return DB::transaction(function () use ($request, $product) {
            $product = Product::where('id', $product->id)
                ->lockForUpdate()
                ->firstOrFail();

            $type = $request->type;
            $quantity = $request->quantity;

            if ($type === 'out' && $product->quantity < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => ["Insufficient stock. Available quantity is {$product->quantity}."]
                ]);
            }

            if ($type === 'in') {
                $product->quantity += $quantity;
            }

            if ($type === 'out') {
                $product->quantity -= $quantity;
            }

            if ($type === 'adjustment') {
                $product->quantity = $quantity;
            }

            $product->save();

            $product->stockMovements()->create([
                'type' => $type,
                'quantity' => $quantity,
                'notes' => $request->notes,
            ]);

            return $product;
        });
    }
}