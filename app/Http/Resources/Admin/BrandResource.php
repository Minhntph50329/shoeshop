<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BrandResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $logoUrl = null;
        if ($this->logo) {
            $logoUrl = str_starts_with($this->logo, 'http') ? $this->logo : asset($this->logo);
        }

        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'slug'           => $this->slug,
            'logo'           => $this->logo,
            'logo_url'       => $logoUrl,
            'is_active'      => (bool) $this->is_active,
            'is_visible'     => (bool) $this->is_visible,
            'products_count' => $this->whenCounted('products'),
            'products'       => $this->whenLoaded('products'),
            'created_at'     => $this->created_at?->toIso8601String(),
            'updated_at'     => $this->updated_at?->toIso8601String(),
            'deleted_at'     => $this->deleted_at?->toIso8601String(),
        ];
    }
}

