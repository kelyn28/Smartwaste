<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\ReplaceProductRequest;
use App\Http\Requests\Api\V1\StoreProductRequest;
use App\Http\Requests\Api\V1\UpdateProductRequest;
use App\Http\Resources\V1\ProductResource;
use App\Models\Product;
use App\Models\User;

class UserProductsController extends APIController
{
    /** GET /api/v1/users/{user}/products */
    public function index(User $user)
    {
        return ProductResource::collection($user->products()->get());
    }

    /** POST /api/v1/users/{user}/products */
    public function store(StoreProductRequest $request, User $user)
    {
        if ($this->isAble('store', Product::class)) {
            return new ProductResource(
                Product::create($request->mappedAttributes(['user' => 'user_id']))
            );
        }

        return $this->notAuthorized('You are not authorized to create that resource.');
    }

    /** PUT /api/v1/users/{user}/products/{product} */
    public function replace(ReplaceProductRequest $request, User $user, Product $product)
    {
        if ($this->isAble('replace', $product)) {
            $product->update($request->mappedAttributes());

            return new ProductResource($product);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }

    /** PATCH /api/v1/users/{user}/products/{product} */
    public function update(UpdateProductRequest $request, User $user, Product $product)
    {
        if ($this->isAble('update', $product)) {
            $product->update($request->mappedAttributes());

            return new ProductResource($product);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }

    /** DELETE /api/v1/users/{user}/products/{product} */
    public function destroy(User $user, Product $product)
    {
        if ($this->isAble('delete', $product)) {
            $product->delete();

            return $this->ok('Product successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }
}
