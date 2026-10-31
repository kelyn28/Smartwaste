<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'type' => 'product',
            'id' => $this->id,
            'attributes' => [
                'product' => $this->product,
                // Ilalagay lang ang description kapag ang route ay para sa single product show (detail view)
                'description' => $this->when($request->routeIs('products.show'), $this->description),
                'status' => $this->status,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],
            'relationships' => [
                'author' => [
                    'links' => [
                        'self' => url('/api/v1/authors/' . $this->user_id), // O kung paano man naka-link ang author mo
                    ]
                ]
            ]
        ];
    }
}