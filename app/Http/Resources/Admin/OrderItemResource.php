<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Resolve image URL
        $imageUrl = null;
        if ($this->productVariant && $this->productVariant->image) {
            $img = $this->productVariant->image;
            $imageUrl = str_starts_with($img, 'http') ? $img : asset($img);
        } elseif ($this->product && $this->product->images && $this->product->images->first()) {
            $img = $this->product->images->first()->url;
            $imageUrl = str_starts_with($img, 'http') ? $img : asset($img);
        } elseif ($this->product && $this->product->image) {
            $img = $this->product->image;
            $imageUrl = str_starts_with($img, 'http') ? $img : asset($img);
        }

        // Resolve variant attributes
        $variantAttributes = null;
        if ($this->productVariant && $this->productVariant->relationLoaded('attributeValues')) {
            $variantAttributes = $this->productVariant->attributeValues->pluck('value')->implode(', ');
        } elseif ($this->attributes_variant) {
            $variantAttributes = $this->attributes_variant;
        }

        return [
            'id'                 => $this->id,
            'order_id'           => $this->order_id,
            'product_id'         => $this->product_id,
            'product_variant_id' => $this->product_variant_id,
            'name'               => $this->name,
            'name_variant'       => $this->name_variant,
            'attributes_variant' => $variantAttributes,
            'image_url'          => $imageUrl,
            'price'              => (float) $this->price,
            'old_price'          => $this->old_price ? (float) $this->old_price : null,
            'effective_price'    => (float) $this->effective_price,
            'quantity'           => (int) $this->quantity,
            'line_total'         => (float) $this->line_total,
        ];
    }
}

