<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $imageUrl = null;
        if ($this->image) {
            $imageUrl = str_starts_with($this->image, 'http') ? $this->image : asset($this->image);
        }

        $price = (float) $this->price;
        $finalPrice = (float) $this->final_price;
        $discount = (float) ($this->discount ?? 0);
        $hasDiscount = $discount > 0 && $finalPrice < $price;

        return [
            'id'                     => $this->id,
            'name'                   => $this->name,
            'slug'                   => $this->slug,
            'sku'                    => $this->sku,
            'price'                  => $price,
            'formatted_price'        => number_format($price, 0, ',', '.') . ' đ',
            'discount'               => $discount,
            'formatted_discount'     => number_format($discount, 0, ',', '.') . ' đ',
            'final_price'            => $finalPrice,
            'formatted_final_price'  => number_format($finalPrice, 0, ',', '.') . ' đ',
            'has_discount'           => $hasDiscount,
            'image_url'              => $imageUrl,
            'stock'                  => (int) $this->stock,
            'is_in_stock'            => (int) $this->stock > 0,
            'views'                  => (int) $this->views,
            'average_rating'         => (float) $this->average_rating,
            'reviews_count'          => (int) $this->reviews_count,
            'brand'                  => $this->brand ? [
                'id'   => $this->brand->id,
                'name' => $this->brand->name,
                'slug' => $this->brand->slug,
            ] : null,
            'categories'             => $this->categories->map(function ($cat) {
                return [
                    'id'   => $cat->id,
                    'name' => $cat->name,
                    'slug' => $cat->slug,
                ];
            }),
            'has_variants'           => $this->variants()->exists(),
            'detail_url'             => route('products.show', $this->slug ?? $this->id),
        ];
    }
}
