<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    private function formatUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        // Nếu là URL bên ngoài (http/https)
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            // Nếu là URL localhost hoặc trỏ về storage local, chuẩn hóa về relative path
            $parsed = parse_url($path);
            if (!empty($parsed['path']) && (str_contains($path, 'localhost') || str_contains($path, '127.0.0.1') || str_contains($path, '.test'))) {
                return '/' . ltrim($parsed['path'], '/');
            }
            return $path;
        }

        return '/' . ltrim($path, '/');
    }

    public function toArray(Request $request): array
    {
        $gallery = [];
        if (!empty($this->gallery) && is_array($this->gallery)) {
            $gallery = array_values(array_filter(array_map(function ($path) {
                return $this->formatUrl($path);
            }, $this->gallery)));
        }

        $image = $this->formatUrl($this->image);

        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'slug'              => $this->slug,
            'sku'               => $this->sku,
            'price'             => (float) $this->price,
            'final_price'       => (float) $this->final_price,
            'discount'          => (float) $this->discount,
            'discount_start'    => $this->discount_start?->toIso8601String(),
            'discount_end'      => $this->discount_end?->toIso8601String(),
            'stock'             => (int) $this->stock,
            'status'            => $this->status,
            'short_description' => $this->short_description,
            'description'       => $this->description,
            'image'             => $image,
            'image_url'         => $image,
            'gallery'           => $gallery,
            'gallery_urls'      => $gallery,
            'views'             => (int) $this->views,
            'average_rating'    => (float) $this->average_rating,
            'reviews_count'     => (int) $this->reviews_count,
            'brand'             => $this->whenLoaded('brand', function () {
                return [
                    'id'   => $this->brand->id,
                    'name' => $this->brand->name,
                    'slug' => $this->brand->slug,
                    'logo' => $this->formatUrl($this->brand->logo),
                ];
            }),
            'categories'        => CategoryResource::collection($this->whenLoaded('categories')),
            'variants'          => ProductVariantResource::collection($this->whenLoaded('variants')),
            'info_attributes'   => $this->whenLoaded('infoAttributeValues', function () {
                return $this->infoAttributeValues->map(function ($val) {
                    return [
                        'attribute_id'   => $val->attribute_id,
                        'attribute_name' => $val->attribute->name ?? null,
                        'value_id'       => $val->id,
                        'value'          => $val->value,
                    ];
                });
            }),
            'created_at'        => $this->created_at?->toIso8601String(),
            'updated_at'        => $this->updated_at?->toIso8601String(),
        ];
    }
}
