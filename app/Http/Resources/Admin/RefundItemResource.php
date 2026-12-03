<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RefundItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $variant = $this->productVariant;
        $variantAttributes = null;
        if ($variant && $variant->relationLoaded('attributeValues')) {
            $variantAttributes = $variant->attributeValues->map(fn($av) => $av->value)->implode(', ');
        }

        // Image priority: variant image > product first image > placeholder
        $imageUrl = null;
        if ($variant && $variant->image) {
            $imageUrl = str_starts_with($variant->image, 'http') ? $variant->image : asset($variant->image);
        } elseif ($this->product && $this->product->relationLoaded('images') && $this->product->images->first()) {
            $path = $this->product->images->first()->url;
            $imageUrl = str_starts_with($path, 'http') ? $path : asset('storage/' . $path);
        }

        return [
            'id'                 => $this->id,
            'product_id'         => $this->product_id,
            'variant_id'         => $this->variant_id,
            'name'               => $this->name,
            'name_variant'       => $this->name_variant,
            'variant_attributes' => $variantAttributes,
            'image_url'          => $imageUrl,
            'quantity'           => (int) $this->quantity,
            'price'              => (float) $this->price,
            'price_variant'      => $this->price_variant ? (float) $this->price_variant : null,
            'effective_price'    => (float) $this->effective_price,
            'line_total'         => (float) $this->line_total,
        ];
    }
}
