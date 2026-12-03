<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WishlistResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $product = $this->product;

        $imageUrl = null;
        if ($product && $product->image) {
            $imageUrl = str_starts_with($product->image, 'http') ? $product->image : asset($product->image);
        }

        $formattedPrice = $product ? number_format((float) $product->price, 0, ',', '.') . ' đ' : '0 đ';
        $finalPrice = $product ? (float) ($product->final_price ?? $product->price) : 0;
        $formattedFinalPrice = number_format($finalPrice, 0, ',', '.') . ' đ';

        return [
            'id'         => $this->id,
            'product_id' => $this->product_id,
            'product'    => $product ? [
                'id'                   => $product->id,
                'name'                 => $product->name,
                'slug'                 => $product->slug,
                'sku'                  => $product->sku ?? 'N/A',
                'image'                => $product->image,
                'image_url'            => $imageUrl,
                'price'                => (float) $product->price,
                'price_formatted'      => $formattedPrice,
                'final_price'          => $finalPrice,
                'final_price_formatted'=> $formattedFinalPrice,
                'discount'             => (float) ($product->discount ?? 0),
                'stock'                => (int) ($product->stock ?? 0),
                'is_in_stock'          => ($product->stock ?? 0) > 0,
                'status'               => $product->status,
                'url'                  => route('products.show', $product->id),
            ] : null,
            'created_at'     => $this->created_at?->toIso8601String(),
            'created_at_fmt' => $this->created_at?->format('d/m/Y H:i'),
        ];
    }
}
