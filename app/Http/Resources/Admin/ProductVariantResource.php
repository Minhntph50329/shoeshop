<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductVariantResource extends JsonResource
{
    private function formatUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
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
        $image = $this->formatUrl($this->image);

        return [
            'id'          => $this->id,
            'product_id'  => $this->product_id,
            'sku'         => $this->sku,
            'price'       => (float) $this->price,
            'stock'       => (int) $this->stock,
            'image'       => $image,
            'image_url'   => $image,
            'is_active'   => (bool) $this->is_active,
            'attributes'  => $this->whenLoaded('attributeValues', function () {
                return $this->attributeValues->map(function ($val) {
                    return [
                        'attribute_id'   => $val->attribute_id,
                        'attribute_name' => $val->attribute->name ?? null,
                        'value_id'       => $val->id,
                        'value'          => $val->value,
                        'color_code'     => $val->color_code,
                    ];
                });
            }),
            'created_at'  => $this->created_at?->toIso8601String(),
            'updated_at'  => $this->updated_at?->toIso8601String(),
        ];
    }
}
