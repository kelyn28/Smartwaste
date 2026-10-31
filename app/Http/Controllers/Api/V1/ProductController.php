<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Product;
use App\Http\Resources\V1\ProductResource;
use App\Http\Filters\V1\ProductFilter;
use Illuminate\Http\Request;

class ProductController extends APIController
{
    /**
     * GET /api/v1/products
     * Returns a paginated list (15 per page). Each product is transformed by ProductResource
     */
    public function index(ProductFilter $filters)
    {
        // Apply the filters from the URL (?status=A, ?product=*x*, ?include=author ...)
        return ProductResource::collection(
            Product::filter($filters)->paginate()
        );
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