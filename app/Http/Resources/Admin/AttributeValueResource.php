<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttributeValueResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'attribute_id' => $this->attribute_id,
            'value'        => $this->value,
            'color_code'   => $this->color_code,
            'is_active'    => (bool) $this->is_active,
            'attribute'    => new AttributeResource($this->whenLoaded('attribute')),
            'created_at'   => $this->created_at?->toIso8601String(),
            'updated_at'   => $this->updated_at?->toIso8601String(),
            'deleted_at'   => $this->deleted_at?->toIso8601String(),
        ];
    }
}

