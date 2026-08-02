<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $items = $this->whenLoaded('items');

        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'items' => CartItemResource::collection($items),
            'total_items' => $this->relationLoaded('items') ? $this->items->sum('quantity') : 0,
            'total_amount' => $this->relationLoaded('items')
                ? (float) $this->items->sum(fn ($item) => $item->price * $item->quantity)
                : 0.0,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
