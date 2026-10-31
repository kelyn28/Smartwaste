<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Product;
use App\Http\Resources\V1\ProductResource;
use Illuminate\Http\Request;

class ProductController extends APIController
{
    /**
     * GET /api/v1/products
     */
    public function index()
    {
        // ?include=author: eager load the authors in one extra query
        if ($this->include('author')) {
            return ProductResource::collection(Product::with('author')->paginate());
        }

        return ProductResource::collection(Product::paginate());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product' => 'required|string|max:255',
            'status'  => 'required|string|max:1',
        ]);

        $product = Product::create($validated);

        return (new ProductResource($product))
                ->response()
                ->setStatusCode(201);
    }

    public function show(Product $product)
    {
        // ?include=author: load the author of this product
        if ($this->include('author')) {
            return new ProductResource($product->load('author'));
        }

        return new ProductResource($product);
    }
}