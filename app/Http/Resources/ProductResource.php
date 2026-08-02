<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'description' => $this->description,
            'price' => (float) $this->price,
            'stock_quantity' => $this->stock_quantity,
            'status' => $this->status,
            'is_active' => (bool) $this->is_active,
            'branch_id' => $this->branch_id,
            'category_id' => $this->category_id,
            'display_name' => $this->whenLoaded('category', fn () => $this->display_name),
            'images' => $this->getMediaUrls('images') ?? [],
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
