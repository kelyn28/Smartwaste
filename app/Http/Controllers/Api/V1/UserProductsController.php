<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\V1\ProductResource;

class UserProductsController extends Controller
{
    public function index(Request $request, $userId)
    {
        // Subukang hanapin ang user, pero kung wala, kunin na lang ang pinakaunang user sa database
        $user = User::find($userId) ?? User::first();

        if (!$user) {
            return response()->json(['message' => 'No users found in database.'], 404);
        }

        $query = $user->products();

        if ($request->has('status')) {
            $query->where('status', $request->query('status'));
        }

        return ProductResource::collection($query->get());
    }
}