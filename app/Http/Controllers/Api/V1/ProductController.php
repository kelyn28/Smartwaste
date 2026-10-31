<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\V1\ProductResource;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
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
        return new ProductResource($product);
    }
}