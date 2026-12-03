<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttributeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'is_variant'   => (bool) $this->is_variant,
            'is_active'    => (bool) $this->is_active,
            'values_count' => $this->whenCounted('values'),
            'values'       => AttributeValueResource::collection($this->whenLoaded('values')),
            'created_at'   => $this->created_at?->toIso8601String(),
            'updated_at'   => $this->updated_at?->toIso8601String(),
            'deleted_at'   => $this->deleted_at?->toIso8601String(),
        ];
    }
}

